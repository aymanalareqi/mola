<?php

use App\Filament\Pages\SiteSettings;
use App\Models\Admin;
use App\Models\Publication;
use App\Models\Setting;
use BezhanSalleh\FilamentShield\Facades\FilamentShield;
use Filament\Facades\Filament;
use Filament\Forms\Components\Repeater;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('protects the website settings page and applies each tab independently', function (): void {
    Storage::fake('uploads');
    $facebookUrl = 'https://www.facebook.com/p/وزارة-الشؤون-القانونية-123/';
    $facebookAnchor = 'href="'.$facebookUrl.'" target="_blank" rel="noopener noreferrer"';
    $this->withoutVite();
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();

    $admin = Admin::create(['name' => 'Settings editor', 'email' => 'settings-editor@example.test', 'password' => 'test-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD)->get(SiteSettings::getUrl())->assertForbidden();

    $permission = array_key_first(FilamentShield::getPages()[SiteSettings::class]['permissions']);
    $admin->givePermissionTo(Permission::findOrCreate($permission, Admin::GUARD));
    $this->get(SiteSettings::getUrl())->assertOk();

    $restoreRepeater = Repeater::fake();
    try {
        $page = Livewire::test(SiteSettings::class);
        $page->set('data.contact.email', 'help@example.test')
            ->set('data.contact.address.ar', 'عنوان جديد')
            ->set('data.contact.address.en', 'New office address')
            ->set('data.contact.working_hours.en', 'Sunday to Thursday, 9 AM–2 PM')
            ->set('data.contact.phones', [['number' => '+967 700 000 000']])
            ->set('data.contact.map_url', 'https://maps.example.test/office')
            ->set('data.general.site_name.ar', '')
            ->call('save', 'contact')
            ->assertHasNoErrors();

        $page->set('data.social.social_links.x', null)
            ->set('data.social.social_links.facebook', 'http://facebook.example.test/ministry')
            ->call('save', 'social')
            ->assertHasErrors(['data.social.social_links.facebook']);

        $page->set('data.social.social_links.facebook', $facebookUrl)
            ->call('save', 'social')
            ->assertHasNoErrors();

        $page->set('data.general.site_name.ar', 'موقع الوزارة')
            ->set('data.general.site_name.en', 'Ministry website')
            ->set('data.general.footer_description.en', 'Updated ministry information')
            ->call('save', 'general')
            ->assertHasNoErrors();

        $publication = Publication::create(['type' => 'research', 'slug' => 'test-report', 'title' => ['ar' => 'دراسة'], 'published_at' => now()]);
        $page->set('data.homepage.homepage_publications', [(string) $publication->id])
            ->set('data.homepage.homepage_indicators', [['label' => ['ar' => 'المهام', 'en' => 'Mandates'], 'value' => 26, 'icon' => []]])
            ->set('data.homepage.homepage_indicators.0.icon', [UploadedFile::fake()->createWithContent('icon.svg', '<svg xmlns="http://www.w3.org/2000/svg"><circle r="5"/></svg>')])
            ->call('save', 'homepage')->assertHasNoErrors();
        $page->set('data.navigation.header_menu', [
            ['kind' => 'dropdown', 'label' => ['ar' => 'الرئيسية'], 'enabled' => true, 'children' => [
                ['kind' => 'internal', 'route' => 'ministry.departments', 'label' => ['ar' => 'دليل القطاعات', 'en' => 'Sector directory'], 'enabled' => true],
                ['kind' => 'internal', 'route' => 'contact.index', 'label' => ['ar' => 'رابط مخفي', 'en' => 'Hidden menu link'], 'enabled' => false],
            ]],
        ])->set('data.navigation.footer_menu', [
            ['label' => ['ar' => 'روابط مفيدة', 'en' => 'Useful links'], 'enabled' => true, 'children' => [
                ['kind' => 'external', 'url' => 'https://example.com/directory', 'label' => ['ar' => 'دليل خارجي', 'en' => 'External directory'], 'new_tab' => true, 'enabled' => true],
            ]],
        ])->call('save', 'navigation')->assertHasNoErrors();

        $page->set('data.navigation.footer_menu.0.children.0.url', 'javascript:alert(1)')
            ->call('save', 'navigation')
            ->assertHasErrors(['data.navigation.footer_menu.0.children.0.url']);
    } finally {
        $restoreRepeater();
    }

    $icon = Setting::where('key', 'homepage_indicators')->sole()->value[0]['icon'];
    Storage::disk('uploads')->assertExists($icon);
    expect($icon)->toStartWith('home-indicators/')->toEndWith('.svg');

    expect(Setting::query()->where('group', 'general')->pluck('key')->all())
        ->toEqualCanonicalizing(['site_name', 'footer_description'])
        ->and(Setting::query()->where('group', 'contact')->pluck('key')->all())
        ->toEqualCanonicalizing(['address', 'working_hours', 'email', 'phones', 'map_url'])
        ->and(Setting::query()->where('key', 'social_links')->sole()->group)->toBe('social')
        ->and(Setting::query()->where('key', 'site_name')->sole()->value['en'])->toBe('Ministry website')
        ->and(Setting::query()->where('key', 'homepage_indicators')->sole()->value[0]['label']['en'])->toBe('Mandates')
        ->and(Setting::query()->where('key', 'social_links')->sole()->value['x'])->toBeNull();
    $this->get('/en/contact')->assertOk()
        ->assertSeeText('Ministry website')
        ->assertSeeText('New office address')
        ->assertSeeText('Sunday to Thursday, 9 AM–2 PM')
        ->assertSeeText('Updated ministry information')
        ->assertSee('mailto:help@example.test')
        ->assertSee('tel:+967700000000')
        ->assertSee('https://maps.example.test/office')
        ->assertSee($facebookAnchor, escape: false)
        ->assertSee('images/mola/site/contact/facebook.svg')
        ->assertDontSee('https://x.com/mola_yemen');
    $this->get('/contact')->assertOk()->assertSeeText('عنوان جديد')->assertSeeText('موقع الوزارة');
    $this->get('/en')->assertOk()
        ->assertSeeText('Sector directory')
        ->assertSee('href="'.url('/en/ministry/departments').'"', false)
        ->assertDontSeeText('Hidden menu link')
        ->assertSeeText('Useful links')
        ->assertSee('href="https://example.com/directory"', false)
        ->assertSee('target="_blank" rel="noopener noreferrer"', false)
        ->assertSeeText('Mandates')
        ->assertSee($facebookAnchor, escape: false)
        ->assertSee('images/mola/site/contact/facebook.svg')
        ->assertSee('mailto:help@example.test')
        ->assertDontSee('images/mola/site/contact/x.svg');
});
