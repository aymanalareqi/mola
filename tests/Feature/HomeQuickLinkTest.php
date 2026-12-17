<?php

use App\Filament\Resources\HomeQuickLinks\Pages\CreateHomeQuickLink;
use App\Filament\Resources\HomeQuickLinks\Pages\EditHomeQuickLink;
use App\Models\Admin;
use App\Models\HomeQuickLink;
use Database\Seeders\HomeQuickLinkSeeder;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('renders active quick links in both languages and only makes safe destinations clickable', function (): void {
    $this->withoutVite();
    Storage::fake();
    $this->seed(HomeQuickLinkSeeder::class);

    expect(HomeQuickLink::query()->orderBy('id')->pluck('id')->all())->toBe([1, 2, 3, 4]);

    $services = HomeQuickLink::query()->findOrFail(1);
    $services->update(['target_url' => '/en?source=quick-access']);
    HomeQuickLink::query()->whereKey(2)->update(['target_url' => 'javascript:alert(1)']);
    HomeQuickLink::query()->whereKey(3)->delete();
    HomeQuickLink::query()->whereKey(4)->update(['is_active' => false]);

    $this->seed(HomeQuickLinkSeeder::class);
    expect(HomeQuickLink::query()->orderBy('id')->pluck('id')->all())->toBe([1, 2, 3, 4]);
    Storage::assertExists($services->icon_path);

    $this->get('/en')->assertOk()
        ->assertSee('id="quick-links-title"', false)
        ->assertSeeTextInOrder(['Quick access', 'Services guide', 'Legislation guide', 'Official Gazette'])
        ->assertDontSeeText('Browse legal books')
        ->assertSee('href="/en?source=quick-access"', false)
        ->assertSee(Storage::url($services->icon_path), false)
        ->assertSee('images/mola/site/quick-links/arrow.svg', false)
        ->assertDontSee('javascript:alert(1)', false);

    $this->get('/')->assertOk()
        ->assertSeeTextInOrder(['الوصول السريع', 'دليل الخدمات', 'دليل التشريعات', 'الجريدة الرسمية'])
        ->assertSeeText('الدستور والقوانين النافذة واللوائح');
});

it('protects quick links with admin permissions and preserves translations on edit', function (): void {
    Storage::fake();
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();

    $admin = Admin::create([
        'name' => 'Quick links editor',
        'email' => 'quick-links@example.test',
        'password' => 'a-test-password',
    ]);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD)->get('/admin/home-quick-links')->assertForbidden();

    $admin->givePermissionTo(Permission::findOrCreate('ViewAny:HomeQuickLink', Admin::GUARD));
    $this->get('/admin/home-quick-links')->assertOk();
    $this->get('/admin/home-quick-links/create')->assertForbidden();

    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    Livewire::test(CreateHomeQuickLink::class)
        ->fillForm([
            'title' => ['ar' => 'خدمات قانونية', 'en' => 'Legal services'],
            'description' => ['ar' => 'خدمات الوزارة', 'en' => 'Ministry services'],
            'icon_path' => UploadedFile::fake()->image('services.png'),
            'target_url' => '//example.test',
        ])
        ->call('create')
        ->assertHasFormErrors(['icon_path', 'target_url']);

    Livewire::test(CreateHomeQuickLink::class)
        ->fillForm([
            'title' => ['ar' => 'خدمات قانونية', 'en' => 'Legal services'],
            'description' => ['ar' => 'خدمات الوزارة', 'en' => 'Ministry services'],
            'icon_path' => UploadedFile::fake()->createWithContent(
                'services.svg',
                '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M3 3h18v18H3z"/><script>example</script></svg>',
            ),
            'target_url' => 'https://example.test/services',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $link = HomeQuickLink::sole();
    $iconPath = $link->icon_path;
    Storage::assertExists($iconPath);
    expect(Storage::get($iconPath))->toContain('<path')->not->toContain('<script');
    Livewire::test(EditHomeQuickLink::class, ['record' => $link->getRouteKey()])
        ->fillForm(['title.en' => 'Service directory'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($link->refresh()->getTranslations('title'))->toBe(['ar' => 'خدمات قانونية', 'en' => 'Service directory'])
        ->and($link->getTranslation('description', 'ar'))->toBe('خدمات الوزارة')
        ->and($link->icon_path)->toBe($iconPath);

    $this->get('/admin/home-quick-links/'.$link->getRouteKey())
        ->assertOk()
        ->assertSee('Service directory');
});
