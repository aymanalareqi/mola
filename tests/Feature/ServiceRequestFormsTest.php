<?php

use App\Filament\Resources\ElectronicServiceRequests\ElectronicServiceRequestResource;
use App\Filament\Resources\ElectronicServiceRequests\Pages\ListElectronicServiceRequests;
use App\Filament\Resources\ElectronicServiceRequests\Pages\ViewElectronicServiceRequest;
use App\Filament\Resources\ElectronicServices\ElectronicServiceResource;
use App\Filament\Resources\ElectronicServices\Pages\EditElectronicService;
use App\Mail\ServiceRequestAccessMail;
use App\Models\Admin;
use App\Models\ElectronicService;
use App\Models\ElectronicServiceRequest;
use Database\Seeders\ElectronicServiceSeeder;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    $this->withoutVite();
    Mail::fake();
    Storage::fake('local');
    Storage::fake('uploads');
    $this->seed(ElectronicServiceSeeder::class);
    RateLimiter::clear('consultation-request:127.0.0.1');
    $this->service = ElectronicService::where('slug', 'draft-law-review')->firstOrFail();
    $this->apply = '/en/services/draft-law-review/request';
    $this->requestFields = [
        ['label_ar' => 'الجهة', 'label_en' => 'Issuing entity', 'type' => 'text', 'required' => true],
        ['label_ar' => 'مسودة المشروع', 'label_en' => 'Draft document', 'type' => 'pdf', 'required' => true],
        ['label_ar' => 'ملاحظات', 'label_en' => null, 'type' => 'textarea', 'required' => false],
    ];
});

it('publishes configurable forms and preserves submitted fields and private attachments when a service is disabled', function (): void {
    $this->get($this->apply)->assertNotFound();
    $this->service->update(['accepts_requests' => true, 'request_fields' => $this->requestFields]);
    $this->get('/en/services/draft-law-review')->assertOk()->assertSeeText('Request this service');
    $this->get($this->apply)->assertOk()->assertSeeText('Issuing entity')->assertSeeText('Draft document')->assertSeeText('ملاحظات');
    $data = [
        'form_version' => $this->service->formVersion(),
        'full_name' => 'Test applicant', 'email' => 'applicant@example.test',
        'subject' => 'Draft request', 'message' => 'Private draft content',
    ];
    $this->from($this->apply)->post($this->apply, $data)->assertSessionHasErrors(['answers.0', 'answers.1']);
    $this->post($this->apply, [...$data, 'form_version' => 'old'])
        ->assertRedirect($this->apply)->assertSessionHasErrors('submission');
    $this->post($this->apply, [...$data, 'answers' => [
        'Test authority', UploadedFile::fake()->create('draft.pdf', 20, 'application/pdf'),
    ]])->assertRedirect($this->apply)->assertSessionHas('service_request_receipt');
    $record = ElectronicServiceRequest::sole();
    expect($record->service->is($this->service))->toBeTrue()
        ->and($record->answers[0]['label'])->toBe(['ar' => 'الجهة', 'en' => 'Issuing entity'])
        ->and($record->answers[0]['value'])->toBe('Test authority');
    Storage::disk('local')->assertExists($record->answers[1]['value']);
    $mail = Mail::sent(ServiceRequestAccessMail::class)->sole();
    expect($mail->accessUrl)->toContain('/en/services/requests/')->and($mail->isConsultation)->toBeFalse();
    parse_str(parse_url($mail->accessUrl, PHP_URL_QUERY), $query);
    $tracking = '/en/services/requests/'.$record->id;
    $attachment = $tracking.'/attachments/1';
    $this->get($attachment)->assertNotFound();
    $this->post($tracking.'/access', ['token' => $query['token']])->assertRedirect($tracking);

    $this->service->update(['accepts_requests' => false, 'request_fields' => []]);
    $this->post($this->apply, $data)->assertNotFound();
    $this->get($tracking)->assertOk()->assertSeeText('Issuing entity')->assertSeeText('Test authority');
    $this->get($attachment)->assertDownload("request-{$record->id}-attachment-2.pdf");
    $this->get($tracking.'/attachments/0')->assertNotFound();
    $this->post($tracking.'/reply', ['message' => 'Following up on my draft'])->assertRedirect($tracking.'#consultation-conversation');
    expect($record->replies()->sole()->message)->toBe('Following up on my draft');
});

it('lets authorized staff configure fields and filter, read, reply and download from the unified request resource', function (): void {
    $admin = Admin::create(['name' => 'Service editor', 'email' => 'editor@example.test', 'password' => 'test-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $this->actingAs($admin, Admin::GUARD);

    $record = ElectronicServiceRequest::create([
        'full_name' => 'Applicant', 'email' => 'applicant@example.test', 'subject' => 'Draft review',
        'message' => 'Private details', 'electronic_service_id' => $this->service->id,
        'answers' => [
            0 => ['label_ar' => 'المسودة', 'label_en' => 'The draft', 'value' => 'service-request-attachments/test.pdf', 'type' => 'pdf'],
        ],
    ]);
    Storage::disk('local')->put($record->answers[0]['value'], '%PDF-1.4');
    $url = route('filament.admin.service-requests.attachment', ['serviceRequest' => $record->id, 'field' => 0]);
    $this->get($url)->assertForbidden();

    foreach (['ViewAny:ElectronicServiceRequest', 'View:ElectronicServiceRequest', 'Update:ElectronicServiceRequest', 'ViewAny:ElectronicService', 'View:ElectronicService', 'Update:ElectronicService'] as $permission) {
        $admin->givePermissionTo(Permission::findOrCreate($permission, Admin::GUARD));
    }

    $this->service->update(['accepts_requests' => true, 'request_fields' => $this->requestFields]);
    $edit = Livewire::test(EditElectronicService::class, ['record' => $this->service->id]);
    $firstKey = array_key_first($edit->get('data.request_fields'));
    $label = 'data.request_fields.'.$firstKey.'.label';
    $edit->assertSet($label.'.ar', 'الجهة')->assertSet($label.'.en', 'Issuing entity')
        ->set($label.'.en', 'Responsible entity')
        ->call('save')->assertHasNoFormErrors();
    $fields = $this->service->fresh()->request_fields;
    expect($fields)->toHaveCount(3)
        ->and($fields[0]['label'])->toBe(['ar' => 'الجهة', 'en' => 'Responsible entity'])
        ->and($fields[0])->not->toHaveKey('label_ar');
    $serviceViewUrl = ElectronicServiceResource::getUrl('view', ['record' => $this->service]);
    foreach (['ar' => 'الجهة', 'en' => 'Responsible entity'] as $locale => $fieldLabel) {
        app()->setLocale($locale);
        $this->get($serviceViewUrl)->assertOk()->assertSeeText(__('Service request form'))->assertSeeText($fieldLabel);
    }
    app()->setLocale('ar');

    $other = ElectronicServiceRequest::create([
        'full_name' => 'Other applicant', 'email' => 'other@example.test', 'subject' => 'Consultation', 'message' => 'Another request',
        'electronic_service_id' => ElectronicService::where('slug', ElectronicService::CONSULTATION)->value('id'),
    ]);

    $legacy = ElectronicServiceRequest::create([
        'full_name' => 'Legacy applicant', 'email' => 'legacy@example.test', 'subject' => 'Legacy consultation', 'message' => 'Previous request',
    ]);
    Livewire::test(ListElectronicServiceRequests::class)
        ->assertCanSeeTableRecords([$record, $other, $legacy])
        ->set('activeTab', 'service-'.$this->service->id)
        ->assertCanSeeTableRecords([$record])->assertCanNotSeeTableRecords([$other, $legacy])
        ->set('activeTab', 'service-'.$other->electronic_service_id)
        ->assertCanSeeTableRecords([$other, $legacy])->assertCanNotSeeTableRecords([$record]);
    $this->get(ElectronicServiceRequestResource::getUrl('view', ['record' => $record]))->assertOk()
        ->assertSeeTextInOrder([__('Status'), __('Request conversation'), __('Submitted fields'), __('Applicant information')])
        ->assertSeeText('المسودة')->assertSee($url);
    $this->get($url)->assertDownload("request-{$record->id}-attachment-1.pdf");
    Livewire::test(ViewElectronicServiceRequest::class, ['record' => $record->id])
        ->callAction('reply', data: ['message' => 'We received the draft.'])->assertHasNoActionErrors();
    Mail::assertSent(ServiceRequestAccessMail::class, fn (ServiceRequestAccessMail $mail): bool => $mail->newReply && ! $mail->isConsultation);
});
