<?php

use App\Enums\ConsultationStatus;
use App\Filament\Resources\ConsultationRequests\ConsultationRequestResource;
use App\Filament\Resources\ConsultationRequests\Pages\ViewConsultationRequest;
use App\Livewire\LegalConsultation;
use App\Mail\ConsultationAccessMail;
use App\Models\Admin;
use App\Models\ConsultationRequest;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    $this->withoutVite();
});

it('links the bilingual services directory and filters available services', function (): void {
    $this->get('/en')->assertOk()->assertSee('href="'.url('/en/services').'"', false);
    $this->get('/services')->assertOk()
        ->assertSeeTextInOrder(['خدمة التوثيق', 'طلب مراجعة مشروع قانون', 'طلب توثيق مستند قانوني', 'طلب استشارة قانونية'])
        ->assertSee('href="'.url('/services/draft-law-review').'"', false);
    $this->get('/services?q='.urlencode('استشارة'))
        ->assertOk()->assertSee('lang="ar" dir="rtl"', false)->assertSee('images/mola/site/services/scales.svg', false)
        ->assertSeeText('طلب استشارة قانونية')->assertDontSeeText('طلب مراجعة مشروع قانون');
    $this->get('/en/services?q=draft+law')->assertOk()
        ->assertSeeText('Request a draft law review')->assertDontSeeText('Request legal document notarization');
    $this->get('/en/services?q=unknown')->assertOk()->assertSeeText('No services match your search.');
    $this->get('/services/notarization')->assertOk()->assertSeeText('خدمة التوثيق')
        ->assertSee('services/notarization.webp')->assertSee('href="'.url('/contact').'"', false);
    $this->get('/en/services/draft-law-review')->assertOk()->assertSeeText('Request a draft law review')
        ->assertSee('href="'.url('/en/contact').'"', false)->assertDontSee('services/notarization.webp');
    $this->get('/en/services/legal-document-notarization')->assertOk()->assertSeeText('Request legal document notarization');
    $this->get('/services/unknown')->assertNotFound();
    $this->get('/en/services/legal-consultation')
        ->assertOk()->assertSee('lang="en" dir="ltr"', false)->assertSeeText('Send request');
    $this->get('/services/legal-consultation')->assertOk()->assertSeeText('إرسال الطلب');
});

it('validates and stores one private consultation per submission and limits repeat attempts', function (): void {
    Mail::fake();
    $key = 'consultation-request:127.0.0.1';
    RateLimiter::clear($key);

    try {
        Livewire::test(LegalConsultation::class)->call('send')
            ->assertHasErrors(['full_name' => 'required', 'email' => 'required', 'subject' => 'required', 'message' => 'required']);
        $values = [
            'full_name' => '  Example Applicant  ',
            'email' => 'applicant@example.test',
            'subject' => 'Consultation topic',
            'message' => '<strong>Private details</strong>',
        ];

        Livewire::test(LegalConsultation::class)->set($values)->call('send')
            ->assertHasNoErrors()->assertSet('sent', true)->assertSet('message', '')
            ->call('send')->assertHasNoErrors();
        $request = ConsultationRequest::sole();
        expect($request->full_name)->toBe('Example Applicant')
            ->and($request->phone)->toBeNull()
            ->and($request->status)->toBe(ConsultationStatus::Received);
        Mail::assertSent(ConsultationAccessMail::class, fn (ConsultationAccessMail $mail): bool => $mail->reference === $request->id
            && $mail->hasTo($request->email) && ! $mail->newReply);

        for ($count = 0; $count < 4; $count++) {
            RateLimiter::hit($key);
        }

        Livewire::test(LegalConsultation::class)->set($values)->call('send')
            ->assertHasErrors('submission')->assertSet('sent', false)->assertSet('message', $values['message']);
        expect(ConsultationRequest::count())->toBe(1);
        $this->get('/services/legal-consultation')->assertOk()->assertDontSee('Private details');
    } finally {
        RateLimiter::clear($key);
    }
});

it('restricts case details and status changes to authorized panel users', function (): void {
    $record = ConsultationRequest::create([
        'full_name' => 'Private Applicant',
        'email' => 'private@example.test',
        'subject' => 'Private topic',
        'message' => '<strong>Private details</strong>',
    ]);
    $admin = Admin::create(['name' => 'Reviewer', 'email' => 'reviewer@example.test', 'password' => 'test-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));

    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $indexUrl = ConsultationRequestResource::getUrl();
    $viewUrl = ConsultationRequestResource::getUrl('view', ['record' => $record]);

    $this->get($viewUrl)->assertRedirect();
    $this->actingAs($admin, Admin::GUARD)->get($indexUrl)->assertForbidden();
    $this->get($viewUrl)->assertForbidden();

    foreach (['ViewAny:ConsultationRequest', 'View:ConsultationRequest'] as $permission) {
        $admin->givePermissionTo(Permission::findOrCreate($permission, Admin::GUARD));
    }

    $this->get($indexUrl)->assertOk()->assertSee('Private Applicant');
    $this->get($viewUrl)->assertOk()->assertSee('&lt;strong&gt;Private details&lt;/strong&gt;', false);
    Livewire::test(ViewConsultationRequest::class, ['record' => $record->getKey()])->assertActionHidden('changeStatus');
    Livewire::test(ViewConsultationRequest::class, ['record' => $record->getKey()])->assertActionHidden('reply');

    $admin->givePermissionTo(Permission::findOrCreate('Update:ConsultationRequest', Admin::GUARD));
    Mail::fake();
    Livewire::test(ViewConsultationRequest::class, ['record' => $record->getKey()])
        ->callAction('reply', data: ['message' => '<b>Private reply</b>'])
        ->assertHasNoActionErrors()
        ->callAction('changeStatus', data: ['status' => ConsultationStatus::InReview->value])
        ->assertHasNoActionErrors();

    expect($record->fresh()->status)->toBe(ConsultationStatus::InReview);
    expect($record->replies()->sole()->admin_id)->toBe($admin->id);
    Mail::assertSent(ConsultationAccessMail::class, fn (ConsultationAccessMail $mail): bool => $mail->newReply && $mail->hasTo($record->email));
    $this->get($viewUrl)->assertOk()->assertSee('&lt;b&gt;Private reply&lt;/b&gt;', false);
});
