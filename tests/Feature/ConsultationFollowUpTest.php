<?php

use App\Mail\ServiceRequestAccessMail;
use App\Models\ElectronicServiceRequest;
use App\Support\ServiceRequestAccess;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

beforeEach(function (): void {
    $this->withoutVite()->withoutDefer();
    Mail::fake();
    RateLimiter::clear('consultation-recovery-ip:127.0.0.1');
    $this->consultation = ElectronicServiceRequest::create([
        'full_name' => 'Test applicant',
        'email' => 'follow-up@example.test',
        'subject' => 'Confidential subject',
        'message' => '<p>Confidential first message</p>',
        'locale' => 'en',
    ]);
    $this->path = '/en/services/legal-consultation/'.$this->consultation->id;
});

it('requires a valid single-use link and scopes the session and replies to one consultation', function (): void {
    $other = $this->consultation->replicate();
    $other->subject = 'Another confidential subject';
    $other->save();
    $otherPath = '/en/services/legal-consultation/'.$other->id;
    $followUp = '/en/services/legal-consultation/follow-up';

    $this->get($this->path)->assertRedirect($followUp);
    $this->post($this->path.'/reply', ['message' => 'Unauthorized'])->assertRedirect($followUp);

    expect(ServiceRequestAccess::send($this->consultation))->toBeTrue();
    $mail = Mail::sent(ServiceRequestAccessMail::class)->sole();
    $this->assertStringNotContainsString('Confidential', $mail->render());
    $this->assertStringContainsString('/en/services/legal-consultation/', $mail->accessUrl);
    parse_str(parse_url($mail->accessUrl, PHP_URL_QUERY), $query);
    $token = $query['token'];
    expect(DB::table('service_request_access_links')->sole()->token_hash)->toBe(hash('sha256', $token));

    $this->get($this->path.'/access?token='.$token)
        ->assertOk()->assertHeader('Referrer-Policy', 'no-referrer')->assertDontSee('Confidential first message');
    $this->post($otherPath.'/access', ['token' => $token])->assertRedirect($followUp);
    $this->post($this->path.'/access', ['token' => $token])->assertRedirect($this->path);
    $this->get($this->path)->assertOk()->assertHeader('Cache-Control', 'no-store, private')
        ->assertSee('&lt;p&gt;Confidential first message&lt;/p&gt;', escape: false);
    $this->get($otherPath)->assertRedirect($followUp);
    $this->post($otherPath.'/reply', ['message' => 'Wrong request'])->assertRedirect($followUp);
    $this->post($this->path.'/reply', ['message' => '  <b>Applicant reply</b>  '])->assertRedirect($this->path.'#consultation-conversation');
    expect($this->consultation->replies()->sole()->message)->toBe('<b>Applicant reply</b>');
    $this->get($this->path)->assertSee('&lt;b&gt;Applicant reply&lt;/b&gt;', escape: false);
    $this->flushSession();
    $this->post($this->path.'/access', ['token' => $token])->assertRedirect($followUp)->assertSessionHas('link_unavailable');
    $this->get($this->path)->assertRedirect($followUp);
});

it('only emails the recorded address and rejects expired links and sessions', function (): void {
    $followUp = '/en/services/legal-consultation/follow-up';
    $data = ['reference' => $this->consultation->id, 'email' => $this->consultation->email];
    RateLimiter::clear('consultation-recovery:'.$this->consultation->id);

    $this->post($followUp, [...$data, 'email' => 'other@example.test'])
        ->assertRedirect($followUp)->assertSessionHas('access_requested', true);
    Mail::assertNothingSent();
    $this->post($followUp, $data)->assertRedirect($followUp)->assertSessionHas('access_requested', true);
    $mail = Mail::sent(ServiceRequestAccessMail::class)->sole();
    expect($mail->hasTo($this->consultation->email))->toBeTrue();
    parse_str(parse_url($mail->accessUrl, PHP_URL_QUERY), $query);

    $this->travel(31)->minutes();
    $this->post($this->path.'/access', ['token' => $query['token']])->assertRedirect($followUp)->assertSessionHas('link_unavailable');
    $this->get($this->path)->assertRedirect($followUp);
    $this->withSession(['consultation_access.'.$this->consultation->id => now()->subSecond()->timestamp])
        ->post($this->path.'/reply', ['message' => 'Expired session'])->assertRedirect($followUp);
    expect($this->consultation->replies()->exists())->toBeFalse();
});
