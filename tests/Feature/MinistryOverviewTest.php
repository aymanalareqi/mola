<?php

use App\Enums\MinistryPage;
use App\Enums\MinistryValueIcon;
use App\Filament\Resources\MinistryOverview\Pages\CreateMinistryOverview;
use App\Filament\Resources\MinistryOverview\Pages\EditMinistryOverview;
use App\Filament\Resources\MinistryOverview\Pages\ListMinistryOverview;
use App\Mason\Ministry\ValuesSection;
use App\Mason\Ministry\VideoSection;
use App\Mason\Ministry\VisionSection;
use App\Models\Admin;
use App\Models\ContentPage;
use Database\Seeders\MinistryOverviewSeeder;
use Database\Seeders\MinistryPagesSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('searches, filters, and reorders Ministry pages from the table', function (): void {
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    app()->setLocale('ar');

    $admin = Admin::create([
        'name' => 'Ministry editor',
        'email' => 'ministry-list@example.test',
        'password' => 'a-test-password',
    ]);
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD);

    $overview = ContentPage::create([
        'slug' => MinistryPage::Overview->value,
        'title' => ['ar' => 'نبذة عن الوزارة', 'en' => 'Ministry overview'],
        'is_active' => true,
        'sort_order' => 1,
    ]);
    $overview->forceFill(['created_at' => '2026-12-15 23:59:59'])->save();

    $message = ContentPage::create([
        'slug' => MinistryPage::Message->value,
        'title' => ['ar' => 'كلمة الوزير', 'en' => 'Minister’s message'],
        'is_active' => false,
        'sort_order' => 2,
    ]);
    $message->forceFill(['created_at' => '2026-12-16 00:00:00'])->save();

    Livewire::test(ListMinistryOverview::class)
        ->searchTable('نبذة')
        ->assertCanSeeTableRecords([$overview])
        ->assertCanNotSeeTableRecords([$message])
        ->call('setTranslatableColumnLocale', 'title', 'en')
        ->searchTable('message')
        ->assertCanSeeTableRecords([$message])
        ->assertCanNotSeeTableRecords([$overview])
        ->searchTable('')
        ->filterTable('created_at', ['from' => '2026-12-15', 'until' => '2026-12-15'])
        ->assertCanSeeTableRecords([$overview])
        ->assertCanNotSeeTableRecords([$message])
        ->resetTableFilters()
        ->filterTable('is_active', false)
        ->assertCanSeeTableRecords([$message])
        ->assertCanNotSeeTableRecords([$overview])
        ->resetTableFilters()
        ->call('toggleTableReordering')
        ->call('reorderTable', [$message->getKey(), $overview->getKey()])
        ->assertHasNoErrors();

    expect($message->refresh()->sort_order)->toBe(1)
        ->and($overview->refresh()->sort_order)->toBe(2);

    $this->withoutVite()->get('/en/ministry')->assertOk()
        ->assertSeeInOrder(['href="'.url('/en/ministry/message').'"', 'href="'.url('/en/ministry').'"'], false);
});

it('publishes the ordered bilingual overview and hides an unpublished page', function (): void {
    $this->withoutVite();
    Storage::fake();
    $this->seed(MinistryOverviewSeeder::class);

    $page = ContentPage::query()->where('slug', ContentPage::MINISTRY_OVERVIEW)->sole();
    $blocks = collect($page->masonContent());
    expect($blocks)->toHaveCount(5)
        ->and(data_get($blocks->firstWhere('attrs.id', ValuesSection::getId()), 'attrs.config.items'))->toHaveCount(4);
    $visionImage = data_get($blocks->firstWhere('attrs.id', VisionSection::getId()), 'attrs.config.image');
    Storage::assertExists($visionImage);

    $this->get('/ministry')->assertOk()
        ->assertSee('lang="ar" dir="rtl"', false)
        ->assertSeeTextInOrder([
            'نبذة عن الوزارة', 'كلمة معالي الوزير', 'السيرة الذاتية للوزير',
            'اختصاصات الوزارة', 'الهيكل التنظيمي', 'القطاعات والإدارات',
        ])
        ->assertSeeTextInOrder(['نبذة عن الوزارة', 'رؤيتنا', 'رسالتنا', 'قيمنا', 'سيادة القانون'])
        ->assertSee(Storage::url($visionImage), false)
        ->assertSee('href="'.url('/en/ministry').'"', false)
        ->assertDontSee('href="#section-', false)
        ->assertDontSee('<video', false);

    $this->get('/en/ministry')->assertOk()
        ->assertSee('lang="en" dir="ltr"', false)
        ->assertSeeTextInOrder([
            'Ministry Overview', 'Message from the Minister', 'Minister’s Biography',
            'Ministry Responsibilities', 'Organizational Structure', 'Sectors and Departments',
        ])
        ->assertSeeTextInOrder(['About the Ministry', 'Our vision', 'Our mission', 'Our values', 'Rule of law'])
        ->assertSeeText('represents the state')
        ->assertSee('href="'.url('/ministry').'"', false);

    $this->get('/ar/ministry')->assertRedirect('/ministry');
    $this->get('/en')->assertOk()->assertSee('href="'.url('/en/ministry').'"', false);

    $page->update(['is_active' => false]);
    $this->seed(MinistryOverviewSeeder::class);
    $this->get('/ministry')->assertNotFound();
    expect($page->refresh()->is_active)->toBeFalse();
});

it('edits overview content and uploads a translated section through Filament', function (): void {
    Storage::fake();
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();

    $admin = Admin::create([
        'name' => 'Ministry editor',
        'email' => 'ministry-editor@example.test',
        'password' => 'a-test-password',
    ]);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD)->get('/admin/ministry-overview')->assertForbidden();

    $admin->givePermissionTo(Permission::findOrCreate('ViewAny:ContentPage', Admin::GUARD));
    $this->get('/admin/ministry-overview')->assertOk();
    $this->get('/admin/ministry-overview/create')->assertForbidden();

    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    Livewire::test(CreateMinistryOverview::class)
        ->fillForm([
            'title' => ['ar' => 'الوزارة', 'en' => 'Ministry'],
            'summary' => ['ar' => 'وصف', 'en' => 'Description'],
            'is_active' => true,
        ])
        ->call('create')->assertHasNoFormErrors();
    $page = ContentPage::sole();

    expect($page->slug)->toBe(ContentPage::MINISTRY_OVERVIEW);

    Livewire::test(EditMinistryOverview::class, ['record' => $page->getRouteKey()])
        ->fillForm([
            'title.en' => 'The Ministry',
            'icon_path' => UploadedFile::fake()->createWithContent('ministry.svg',
                '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><circle cx="10" cy="10" r="8"/></svg>',
            ),
        ])
        ->call('save')->assertHasNoFormErrors();

    $iconPath = $page->refresh()->icon_path;
    Storage::assertExists($iconPath);
    $this->get('/en/ministry')->assertOk()->assertSee(Storage::url($iconPath), false);

    Livewire::test(EditMinistryOverview::class, ['record' => $page->getRouteKey()])
        ->callAction(
            TestAction::make('handleBrick')->schemaComponent('content')->arguments([
                'id' => VisionSection::getId(), 'mode' => 'insert',
            ]),
            [
                'title' => ['ar' => 'رؤيتنا', 'en' => 'Our vision'],
                'body' => ['ar' => 'نص الرؤية', 'en' => 'Vision text'],
                'image' => UploadedFile::fake()->image('vision.jpg'),
            ],
        )
        ->assertHasNoActionErrors()
        ->call('save')->assertHasNoFormErrors();

    $block = $page->refresh()->content[0]['attrs']['config'];
    expect($page->content[0]['attrs']['id'])->toBe('ministry-vision');
    Storage::assertExists($block['image']);
    expect($page->getTranslations('title'))->toBe(['ar' => 'الوزارة', 'en' => 'The Ministry'])
        ->and($block['body'])->toBe(['ar' => 'نص الرؤية', 'en' => 'Vision text']);

    $legacyContent = $page->content;
    $legacyContent[0]['attrs']['id'] = 'ministry-section';
    $legacyContent[0]['attrs']['config']['layout'] = 'vision';
    $page->update(['content' => $legacyContent]);
    $this->get('/en/ministry')->assertOk()->assertSeeText('Vision text');

    Livewire::test(EditMinistryOverview::class, ['record' => $page->getRouteKey()])
        ->assertSet('data.content.0.attrs.id', VisionSection::getId())
        ->callAction(
            TestAction::make('handleBrick')->schemaComponent('content')->arguments([
                'id' => VisionSection::getId(), 'mode' => 'edit', 'blockIndex' => 0, 'config' => $block,
            ]),
            ['title.en' => 'Updated vision'],
        )
        ->assertHasNoActionErrors()
        ->call('save')->assertHasNoFormErrors();

    $updatedBlock = $page->refresh()->content[0]['attrs']['config'];
    expect($updatedBlock['title'])->toBe(['ar' => 'رؤيتنا', 'en' => 'Updated vision'])
        ->and($updatedBlock['body'])->toBe($block['body'])
        ->and($updatedBlock['image'])->toBe($block['image']);

    $this->get('/admin/ministry-overview/'.$page->getRouteKey())->assertOk()->assertSee('The Ministry');
    $this->get('/en/ministry')->assertOk()->assertSeeText('Vision text');
});

it('publishes each Ministry route with its Mason content and active navigation', function (): void {
    $this->withoutVite();
    Storage::fake();
    $this->seed(MinistryPagesSeeder::class);

    Storage::assertExists([
        'content-pages/ministry/minister.webp',
        'content-pages/ministry/meeting-table.webp',
        'content-pages/ministry/meeting.webp',
        'content-pages/ministry/meeting-council.webp',
    ]);

    foreach (MinistryPage::cases() as $page) {
        $path = '/ministry'.$page->path();
        $iconPath = ContentPage::query()->where('slug', $page->value)->sole()->icon_path;
        Storage::assertExists($iconPath);
        $this->get($path)->assertOk()->assertSee('lang="ar" dir="rtl"', false);
        $this->get('/en'.$path)->assertOk()->assertSee('lang="en" dir="ltr"', false)
            ->assertSee('href="'.url('/en'.$path).'"', false)
            ->assertSee(Storage::url($iconPath), false)
            ->assertSee('aria-current="page"', false);
    }

    $this->get('/en/ministry/message')->assertSeeText('Welcome to the Ministry');
    $this->get('/en/ministry/biography')->assertSeeText('Education');
    $this->get('/en/ministry/mandates')->assertSeeText('Represent the state');
    $this->get('/en/ministry/organization')->assertSeeText('Ministry Council');
    $this->get('/en/ministry/departments')->assertSeeText('General Directorate of Data processing')->assertDontSeeText('Ministry Council');
});

it('uploads an SVG in the values brick and keeps the other icons from older content', function (): void {
    $this->withoutVite();
    Storage::fake();
    $this->seed(MinistryOverviewSeeder::class);
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();

    $admin = Admin::create([
        'name' => 'Ministry editor',
        'email' => 'values-editor@example.test',
        'password' => 'a-test-password',
    ]);
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD);

    $page = ContentPage::sole();
    $blocks = $page->masonContent();
    $index = array_search(ValuesSection::getId(), array_column(array_column($blocks, 'attrs'), 'id'), true);
    $config = $blocks[$index]['attrs']['config'];
    $legacyConfig = $config;
    unset($legacyConfig['items'][1]['icon_path']);
    $legacyConfig['items'][1]['icon'] = MinistryValueIcon::Scale->value;
    $blocks[$index]['attrs']['config'] = $legacyConfig;
    $page->update(['content' => $blocks]);

    $action = TestAction::make('handleBrick')->schemaComponent('content')->arguments([
        'id' => ValuesSection::getId(), 'mode' => 'edit', 'blockIndex' => $index, 'config' => $config,
    ]);
    $items = array_map(fn (array $item): array => [...$item, 'icon_path' => [$item['icon_path']]], $config['items']);
    $items[0]['icon_path'] = [UploadedFile::fake()->createWithContent('value.svg',
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 10 10"><script>test()</script><path d="M0 0h10v10z"/></svg>',
    )];

    Livewire::test(EditMinistryOverview::class, ['record' => $page->getRouteKey()])
        ->callAction($action, ['items' => $items])
        ->assertHasNoActionErrors()
        ->call('save')->assertHasNoFormErrors();

    $saved = $page->refresh()->masonContent()[$index]['attrs']['config']['items'];
    expect($saved[0]['icon_path'])->toStartWith(MinistryValueIcon::DIRECTORY.'/')
        ->not->toBe($config['items'][0]['icon_path'])
        ->and($saved[1]['icon_path'])->toBe(MinistryValueIcon::Scale->path());
    Storage::assertExists($saved[0]['icon_path']);
    expect(Storage::get($saved[0]['icon_path']))->toContain('viewBox')->not->toContain('<script');
    $this->get('/en/ministry')->assertOk()->assertSee(Storage::url($saved[0]['icon_path']), false);
});

it('requires the selected video source and switches an existing upload to a YouTube ID', function (): void {
    $this->withoutVite();
    Storage::fake();
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();

    $admin = Admin::create([
        'name' => 'Ministry editor',
        'email' => 'video-editor@example.test',
        'password' => 'a-test-password',
    ]);
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD);

    $path = 'content-pages/video/intro.mp4';
    Storage::put($path, 'test video');
    $page = ContentPage::create([
        'slug' => ContentPage::MINISTRY_OVERVIEW,
        'title' => ['ar' => 'الوزارة', 'en' => 'The Ministry'],
        'is_active' => true,
        'content' => [[
            'type' => 'masonBrick',
            'attrs' => [
                'id' => VideoSection::getId(),
                'config' => ['title' => ['ar' => 'المقدمة', 'en' => 'Introduction'], 'video' => $path],
            ],
        ]],
    ]);
    $this->get('/en/ministry')->assertOk()->assertSee('src="'.Storage::url($path).'"', false);
    $config = $page->masonContent()[0]['attrs']['config'];
    expect($config['video_source'])->toBe('upload');

    $editVideo = TestAction::make('handleBrick')->schemaComponent('content')->arguments([
        'id' => VideoSection::getId(), 'mode' => 'edit', 'blockIndex' => 0, 'config' => $config,
    ]);

    Livewire::test(EditMinistryOverview::class, ['record' => $page->getRouteKey()])
        ->callAction($editVideo, ['video_source' => 'upload', 'video' => []])
        ->assertHasActionErrors(['video' => 'required']);

    Livewire::test(EditMinistryOverview::class, ['record' => $page->getRouteKey()])
        ->callAction($editVideo, ['video_source' => 'youtube', 'youtube_id' => 'https://example.com/watch?v=M7lc1UVf-VE'])
        ->assertHasActionErrors(['youtube_id' => 'regex']);

    $youtubeId = 'M7lc1UVf-VE';
    Livewire::test(EditMinistryOverview::class, ['record' => $page->getRouteKey()])
        ->callAction($editVideo, ['video_source' => 'youtube', 'youtube_id' => 'https://www.youtube.com/watch?v='.$youtubeId.'&t=30'])
        ->assertHasNoActionErrors()
        ->call('save')->assertHasNoFormErrors();

    $saved = $page->refresh()->masonContent()[0]['attrs']['config'];
    expect($saved)->toHaveKeys(['video_source', 'youtube_id'])->not->toHaveKey('video');
    expect($saved['youtube_id'])->toBe($youtubeId);
    Storage::assertExists($path);
    foreach (['/ministry', '/en/ministry'] as $url) {
        $this->get($url)->assertOk()->assertSee('https://www.youtube.com/embed/'.$youtubeId, false)
            ->assertDontSee(Storage::url($path), false);
    }

    Livewire::test(EditMinistryOverview::class, ['record' => $page->getRouteKey()])
        ->callAction(TestAction::make('handleBrick')->schemaComponent('content')->arguments([
            'id' => VideoSection::getId(), 'mode' => 'edit', 'blockIndex' => 0, 'config' => $saved,
        ]), [
            'video_source' => 'upload',
            'video' => UploadedFile::fake()->create('intro.webm', 16, 'video/webm'),
        ])
        ->assertHasNoActionErrors()
        ->call('save')->assertHasNoFormErrors();

    $uploaded = $page->refresh()->masonContent()[0]['attrs']['config'];
    expect($uploaded)->toHaveKey('video')->not->toHaveKey('youtube_id');
    Storage::assertExists($uploaded['video']);
    $this->get('/en/ministry')->assertOk()->assertSee(Storage::url($uploaded['video']), false)
        ->assertDontSee('https://www.youtube.com/embed/'.$youtubeId, false);
});
