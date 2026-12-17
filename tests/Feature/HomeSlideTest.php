<?php

use App\Filament\Resources\HomeSlides\Pages\CreateHomeSlide;
use App\Filament\Resources\HomeSlides\Pages\EditHomeSlide;
use App\Filament\Resources\HomeSlides\Pages\ListHomeSlides;
use App\Models\Admin;
use App\Models\HomeSlide;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();

    $admin = Admin::create([
        'name' => 'Content editor',
        'email' => 'editor@example.test',
        'password' => 'a-test-password',
    ]);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));

    $this->actingAs($admin, Admin::GUARD);
});

it('creates and edits a bilingual home slide without replacing its existing image', function (): void {
    auth(Admin::GUARD)->user()->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    Storage::fake('public');

    Livewire::test(CreateHomeSlide::class)
        ->fillForm([
            'title' => ['ar' => 'خدمات الوزارة', 'en' => 'Ministry services'],
            'summary' => ['ar' => 'تعرف على خدماتنا', 'en' => 'Explore our services'],
            'action_label' => ['ar' => 'استكشف', 'en' => 'Explore'],
            'action_url' => '/services',
            'sort_order' => 2,
            'image_path' => UploadedFile::fake()->image('hero.png'),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $slide = HomeSlide::sole();
    $imagePath = $slide->image_path;
    expect($slide->getTranslations('title'))->toBe(['ar' => 'خدمات الوزارة', 'en' => 'Ministry services'])
        ->and($slide->getTranslation('summary', 'en'))->toBe('Explore our services')
        ->and($slide->getTranslation('action_label', 'ar'))->toBe('استكشف')
        ->and($slide->is_active)->toBeFalse();
    expect($imagePath)->toStartWith('home-slides/');
    Storage::disk('public')->assertExists($imagePath);

    Livewire::test(EditHomeSlide::class, ['record' => $slide->getRouteKey()])
        ->assertFormSet(['title.ar' => 'خدمات الوزارة', 'title.en' => 'Ministry services'])
        ->fillForm(['title.en' => 'Ministry resources', 'is_active' => true])
        ->call('save')
        ->assertHasNoFormErrors();

    $slide->refresh();
    expect($slide->getTranslations('title'))->toBe(['ar' => 'خدمات الوزارة', 'en' => 'Ministry resources'])
        ->and($slide->image_path)->toBe($imagePath)
        ->and($slide->is_active)->toBeTrue();
    $this->get('/admin/home-slides/'.$slide->getRouteKey())->assertOk()->assertSee('Ministry resources');

    app()->setLocale('ar');
    Livewire::test(ListHomeSlides::class)
        ->searchTable('خدمات')
        ->assertCanSeeTableRecords([$slide])
        ->call('setTranslatableColumnLocale', 'title', 'en')
        ->searchTable('resources')
        ->assertCanSeeTableRecords([$slide]);
});

it('requires an Arabic title and rejects unsafe slide destinations', function (): void {
    auth(Admin::GUARD)->user()->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));

    Livewire::test(CreateHomeSlide::class)
        ->fillForm(['title.en' => 'English title', 'action_url' => '//example.test'])
        ->call('create')
        ->assertHasFormErrors(['title.ar' => 'required', 'action_url']);
});

it('allows slide listing through the corresponding admin permission', function (): void {
    $this->get('/admin/home-slides')->assertForbidden();

    auth(Admin::GUARD)->user()->givePermissionTo(Permission::findOrCreate('ViewAny:HomeSlide', Admin::GUARD));

    $this->get('/admin/home-slides')->assertOk();
    $this->get('/admin/home-slides/create')->assertForbidden();
});
