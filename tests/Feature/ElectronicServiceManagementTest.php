<?php

use App\Filament\Resources\ElectronicServices\ElectronicServiceResource;
use App\Filament\Resources\ElectronicServices\Pages\CreateElectronicService;
use App\Filament\Resources\ElectronicServices\Pages\EditElectronicService;
use App\Filament\Resources\ElectronicServices\Pages\ListElectronicServices;
use App\Models\Admin;
use App\Models\ElectronicService;
use App\Models\ElectronicServiceRequest;
use Database\Seeders\ElectronicServiceSeeder;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    Storage::fake('uploads');
    $this->seed(ElectronicServiceSeeder::class);
});

it('lets authorized editors add and update a bilingual service, upload its artwork and control visibility', function (): void {
    $this->withoutVite();
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();

    $editor = Admin::create(['name' => 'Editor', 'email' => 'services-editor@example.test', 'password' => 'test-password']);
    $editor->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($editor, Admin::GUARD)->get(ElectronicServiceResource::getUrl())->assertForbidden();
    $editor->givePermissionTo(Permission::findOrCreate('ViewAny:ElectronicService', Admin::GUARD));
    $this->get(ElectronicServiceResource::getUrl())->assertOk();
    $this->get(ElectronicServiceResource::getUrl('create'))->assertForbidden();

    $first = ElectronicService::where('slug', 'notarization')->firstOrFail();
    Livewire::test(ListElectronicServices::class)->call('reorderTable', [$first->id]);
    expect($first->fresh()->sort_order)->toBe(1);

    foreach (['Create', 'View', 'Update'] as $permission) {
        $editor->givePermissionTo(Permission::findOrCreate($permission.':ElectronicService', Admin::GUARD));
    }

    $this->get(ElectronicServiceResource::getUrl('create'))->assertOk();
    Livewire::test(CreateElectronicService::class)->fillForm([
        'slug' => 'new-legal-service',
        'title' => ['ar' => 'خدمة قانونية مضافة', 'en' => 'New legal service'],
        'summary' => ['ar' => 'ملخص الخدمة', 'en' => 'Service summary'],
        'description' => ['ar' => 'تفاصيل الخدمة من لوحة التحكم'],
        'sort_order' => 0,
        'published' => false,
        'icon_path' => UploadedFile::fake()->createWithContent('icon.svg', '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M3 3h18v18H3z"/><script>example</script></svg>'),
        'cover_path' => UploadedFile::fake()->image('cover.jpg'),
    ])->call('create')->assertHasNoFormErrors();

    $service = ElectronicService::where('slug', 'new-legal-service')->sole();
    Storage::disk('uploads')->assertExists([$service->icon_path, $service->cover_path]);
    expect(Storage::disk('uploads')->get($service->icon_path))->not->toContain('<script');
    $this->get('/services/directory')->assertOk()->assertDontSeeText('خدمة قانونية مضافة');
    $this->get('/en/services/new-legal-service')->assertNotFound();
    $this->get(ElectronicServiceResource::getUrl('view', ['record' => $service]))->assertOk();
    $this->get(ElectronicServiceResource::getUrl('edit', ['record' => $service]))->assertOk();

    Livewire::test(EditElectronicService::class, ['record' => $service->id])
        ->fillForm(['title.en' => 'Updated legal service', 'published' => true])
        ->call('save')->assertHasNoFormErrors();

    expect($service->fresh()->getTranslation('title', 'ar'))->toBe('خدمة قانونية مضافة');
    $this->get('/en/services/directory')->assertOk()->assertSeeTextInOrder(['Updated legal service', 'Notarization service']);
    $this->get('/en/services/directory?q=Updated')->assertOk()->assertSeeText('Updated legal service')->assertDontSeeText('Notarization service');
    $this->get('/en/services/new-legal-service')->assertOk()
        ->assertSeeText('Updated legal service')->assertSeeText('تفاصيل الخدمة من لوحة التحكم')
        ->assertSee($service->fresh()->coverUrl())->assertSee($service->fresh()->iconUrl());
});

it('hides unpublished consultation intake while keeping follow-up available to existing applicants', function (): void {
    $this->withoutVite();
    $serviceRequest = ElectronicServiceRequest::create([
        'full_name' => 'Applicant',
        'email' => 'applicant@example.test',
        'subject' => 'Existing consultation',
        'message' => 'Private consultation contents',
    ]);

    ElectronicService::where('slug', ElectronicService::CONSULTATION)->firstOrFail()->update(['published' => false]);
    $this->get('/en/services/directory')->assertOk()->assertDontSeeText('Request a legal consultation');
    $this->get('/en/services/legal-consultation')->assertNotFound();
    $this->get('/en/services/legal-consultation/follow-up')->assertOk();
    $this->withSession(['consultation_access.'.$serviceRequest->id => now()->addMinutes(5)->timestamp])
        ->get('/en/services/legal-consultation/'.$serviceRequest->id)
        ->assertOk()->assertSeeText('Private consultation contents');
});
