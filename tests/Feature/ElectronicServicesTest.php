<?php

use App\Enums\ServiceRequestStatus;
use App\Filament\Resources\ElectronicServiceRequests\ElectronicServiceRequestResource;
use App\Filament\Resources\ElectronicServiceRequests\Pages\ViewElectronicServiceRequest;
use App\Livewire\LegalConsultation;
use App\Mail\ServiceRequestAccessMail;
use App\Models\Admin;
use App\Models\ElectronicService;
use App\Models\ElectronicServiceRequest;
use Database\Seeders\ElectronicServiceSeeder;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    $this->withoutVite();
    Storage::fake('uploads');
    $this->seed(ElectronicServiceSeeder::class);
});

it('restores missing default services without overwriting existing services or artwork', function (): void {
    $service = ElectronicService::where('slug', 'notarization')->sole();
    $originalCount = ElectronicService::count();
    $service->update(['title' => ['ar' => 'توثيق مخصص', 'en' => 'Custom notarization'], 'published' => false]);
    Storage::disk('uploads')->put($service->cover_path, 'custom artwork');
    ElectronicService::where('slug', 'draft-law-review')->delete();

    $this->seed(ElectronicServiceSeeder::class);

    expect(ElectronicService::count())->toBe($originalCount)
        ->and($service->fresh()->getTranslation('title', 'en'))->toBe('Custom notarization')
        ->and($service->fresh()->published)->toBeFalse()
        ->and(Storage::disk('uploads')->get($service->cover_path))->toBe('custom artwork');
    $this->assertDatabaseHas('electronic_services', ['slug' => 'draft-law-review']);
});

it('embeds the legal consultation chat on both services landing pages', function (): void {
    $this->get('/en')->assertOk()->assertSee('href="'.url('/en/services').'"', false);

    foreach ([
        ['', 'ar', 'طلب استشارة قانونية'],
        ['/en', 'en', 'Request a legal consultation'],
    ] as [$prefix, $locale, $title]) {
        $chatUrl = config('services.tawk.chat_urls.'.$locale);

        $this->get($prefix.'/services')->assertOk()
            ->assertSeeText($title)
            ->assertSee('<iframe src="'.$chatUrl.'"', false)
            ->assertSee('href="'.$chatUrl.'"', false)
            ->assertSee('href="'.url($prefix.'/services/directory').'"', false);
    }
});

it('filters the bilingual services directory', function (): void {
    $this->get('/services/directory')->assertOk()
        ->assertSeeTextInOrder(['خدمة التوثيق', 'طلب مراجعة مشروع قانون', 'طلب توثيق مستند قانوني', 'طلب استشارة قانونية'])
        ->assertSeeInOrder([
            'images/mola/site/services/notarization-stamp.svg',
            'images/mola/site/services/draft-law-review.svg',
            'images/mola/site/services/legal-document-notarization.svg',
            'images/mola/site/services/legal-consultation.svg',
        ], false)
        ->assertSee('href="'.url('/services/draft-law-review').'"', false);
    $this->get('/services/directory?q='.urlencode('استشارة'))
        ->assertOk()->assertSee('lang="ar" dir="rtl"', false)->assertSee('images/mola/site/services/legal-consultation.svg', false)
        ->assertSee('images/mola/site/services/icon-background.svg', false)
        ->assertSeeText('طلب استشارة قانونية')->assertDontSeeText('طلب مراجعة مشروع قانون');
    $this->get('/en/services/directory?q=draft+law')->assertOk()
        ->assertSeeText('Request a draft law review')->assertDontSeeText('Request legal document notarization');
    $this->get('/en/services/directory?q=unknown')->assertOk()->assertSeeText('No services match your search.');
    $this->get('/services/notarization')->assertOk()->assertSeeText('خدمة التوثيق')
        ->assertSee('services/notarization.webp')->assertSee('href="'.url('/contact').'"', false);
    $this->get('/en/services/draft-law-review')->assertOk()->assertSeeText('Request a draft law review')
        ->assertSee('href="'.url('/en/contact').'"', false)->assertDontSee('services/notarization.webp');
    $this->get('/en/services/legal-document-notarization')->assertOk()->assertSeeText('Request legal document notarization');
    $this->get('/services/unknown')->assertNotFound();
    $this->get('/en/services/legal-consultation')
        ->assertOk()->assertSee('lang="en" dir="ltr"', false)
        ->assertSee('images/mola/site/services/legal-consultation.svg', false)->assertSeeText('Send request');
    $this->get('/services/legal-consultation')->assertOk()->assertSeeText('إرسال الطلب');
});

it('displays an uploaded icon over the same background on the directory and service pages', function (): void {
    $background = asset('images/mola/site/services/icon-background.svg');
    $iconPath = 'electronic-services/icons/custom.svg';
    $iconUrl = Storage::disk('uploads')->url($iconPath);

    foreach (['draft-law-review', ElectronicService::CONSULTATION] as $slug) {
        ElectronicService::where('slug', $slug)->sole()->update(['icon_path' => $iconPath]);

        $this->get('/en/services/'.$slug)->assertOk()->assertSeeInOrder([$background, $iconUrl], false);
    }

    $this->get('/services/directory?q='.urlencode('مراجعة'))
        ->assertOk()->assertSeeInOrder([$background, $iconUrl], false)
        ->assertDontSee('images/mola/site/services/draft-law-review.svg', false);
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
        $request = ElectronicServiceRequest::sole();
        expect($request->full_name)->toBe('Example Applicant')
            ->and($request->phone)->toBeNull()
            ->and($request->status)->toBe(ServiceRequestStatus::Received);
        Mail::assertSent(ServiceRequestAccessMail::class, fn (ServiceRequestAccessMail $mail): bool => $mail->reference === $request->id
            && $mail->hasTo($request->email) && ! $mail->newReply);

        for ($count = 0; $count < 4; $count++) {
            RateLimiter::hit($key);
        }

        Livewire::test(LegalConsultation::class)->set($values)->call('send')
            ->assertHasErrors('submission')->assertSet('sent', false)->assertSet('message', $values['message']);
        expect(ElectronicServiceRequest::count())->toBe(1);
        $this->get('/services/legal-consultation')->assertOk()->assertDontSee('Private details');
    } finally {
        RateLimiter::clear($key);
    }
});

it('restricts case details and status changes to authorized panel users', function (): void {
    $record = ElectronicServiceRequest::create([
        'full_name' => 'Private Applicant',
        'email' => 'private@example.test',
        'subject' => 'Private topic',
        'message' => '<strong>Private details</strong>',
    ]);
    $admin = Admin::create(['name' => 'Reviewer', 'email' => 'reviewer@example.test', 'password' => 'test-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));

    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $indexUrl = ElectronicServiceRequestResource::getUrl();
    $viewUrl = ElectronicServiceRequestResource::getUrl('view', ['record' => $record]);

    $this->get($viewUrl)->assertRedirect();
    $this->actingAs($admin, Admin::GUARD)->get($indexUrl)->assertForbidden();
    $this->get($viewUrl)->assertForbidden();

    foreach (['ViewAny:ElectronicServiceRequest', 'View:ElectronicServiceRequest'] as $permission) {
        $admin->givePermissionTo(Permission::findOrCreate($permission, Admin::GUARD));
    }

    $this->get($indexUrl)->assertOk()->assertSee('Private Applicant');
    $this->get($viewUrl)->assertOk()->assertSee('&lt;strong&gt;Private details&lt;/strong&gt;', false);
    Livewire::test(ViewElectronicServiceRequest::class, ['record' => $record->getKey()])->assertActionHidden('changeStatus');
    Livewire::test(ViewElectronicServiceRequest::class, ['record' => $record->getKey()])->assertActionHidden('reply');

    $admin->givePermissionTo(Permission::findOrCreate('Update:ElectronicServiceRequest', Admin::GUARD));
    Mail::fake();
    Livewire::test(ViewElectronicServiceRequest::class, ['record' => $record->getKey()])
        ->callAction('reply', data: ['message' => '<b>Private reply</b>'])
        ->assertHasNoActionErrors()
        ->callAction('changeStatus', data: ['status' => ServiceRequestStatus::InReview->value])
        ->assertHasNoActionErrors();

    expect($record->fresh()->status)->toBe(ServiceRequestStatus::InReview);
    expect($record->replies()->sole()->admin_id)->toBe($admin->id);
    Mail::assertSent(ServiceRequestAccessMail::class, fn (ServiceRequestAccessMail $mail): bool => $mail->newReply && $mail->hasTo($record->email));
    $this->get($viewUrl)->assertOk()->assertSee('&lt;b&gt;Private reply&lt;/b&gt;', false);
});

it('matches literal search symbols in translated service fields', function (string $symbol): void {
    ElectronicService::where('slug', 'notarization')->sole()->update([
        'summary' => ['ar' => "خدمة {$symbol}", 'en' => "Service {$symbol}"],
    ]);

    $this->get('/en/services/directory?'.http_build_query(['q' => $symbol]))->assertOk()
        ->assertSee('href="'.url('/en/services/notarization').'"', false)
        ->assertDontSee('href="'.url('/en/services/draft-law-review').'"', false);
})->with(['%', '_', '!']);
