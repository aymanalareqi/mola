<?php

use App\Enums\MinistryPage;
use App\Enums\MinistryValueIcon;
use App\Filament\Resources\MinistryOverview\Pages\CreateMinistryOverview;
use App\Filament\Resources\MinistryOverview\Pages\EditMinistryOverview;
use App\Filament\Resources\MinistryOverview\Pages\ListMinistryOverview;
use App\Mason\Ministry\BiographySection;
use App\Mason\Ministry\MissionSection;
use App\Mason\Ministry\NumberedListSection;
use App\Mason\Ministry\OrganizationSection;
use App\Mason\Ministry\TextSection;
use App\Mason\Ministry\ValuesSection;
use App\Mason\Ministry\VideoSection;
use App\Mason\Ministry\VisionSection;
use App\Mason\MinistrySection;
use App\Models\Admin;
use App\Models\ContentPage;
use App\Support\SiteNavigation;
use App\Support\SiteSettings;
use Database\Seeders\MinistryOverviewSeeder;
use Database\Seeders\MinistryPagesSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('shows a localized empty state only when the ministry page has no rendered content', function (): void {
    $this->withoutVite();
    $page = ContentPage::create([
        'slug' => 'test',
        'title' => ['ar' => 'تجربة', 'en' => 'Test'],
        'published' => true,
    ]);
    $this->get('/ministry/test')->assertOk()->assertSeeText('المحتوى غير متوفر');
    $this->get('/en/ministry/test')->assertOk()->assertSeeText('Content is unavailable');

    $page->update(['content' => [MinistrySection::block([
        'layout' => 'empty', 'title' => ['ar' => 'سيُنشر قريبًا', 'en' => 'Coming soon'],
    ])]]);
    $this->get('/en/ministry/test')->assertSeeText('Coming soon')->assertDontSeeText('Content is unavailable');

    $page->update(['content' => [MinistrySection::block([
        'layout' => 'text', 'title' => ['ar' => 'المقدمة'],
    ])]]);
    $this->get('/ministry/test')->assertSeeText('المقدمة')->assertDontSeeText('المحتوى غير متوفر');

    ContentPage::create([
        'slug' => MinistryPage::Message->value,
        'title' => ['ar' => 'كلمة الوزير'],
        'content' => ['type' => 'doc', 'content' => []],
        'published' => true,
    ]);
    $this->get('/ministry/message')->assertOk()->assertSeeText('المحتوى غير متوفر')->assertDontSee('<article', false);
});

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
        'published' => true,
        'sort_order' => 1,
    ]);
    $overview->forceFill(['created_at' => '2026-12-15 23:59:59'])->save();

    $message = ContentPage::create([
        'slug' => MinistryPage::Message->value,
        'title' => ['ar' => 'كلمة الوزير', 'en' => 'Minister’s message'],
        'published' => false,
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
        ->filterTable('published', false)
        ->assertCanSeeTableRecords([$message])
        ->assertCanNotSeeTableRecords([$overview])
        ->resetTableFilters()
        ->call('toggleTableReordering')
        ->call('reorderTable', [$message->getKey(), $overview->getKey()])
        ->assertHasNoErrors();

    expect($message->refresh()->sort_order)->toBe(1)
        ->and($overview->refresh()->sort_order)->toBe(2);

    $this->withoutVite()->get('/en/ministry')->assertOk()->assertDontSee('/ministry/message');
    $message->update(['published' => true]);
    $this->get('/en/ministry')->assertOk()
        ->assertSeeInOrder(['href="'.url('/en/ministry/message').'"', 'href="'.url('/en/ministry').'"'], false);
});

it('publishes the ordered bilingual overview and hides an unpublished page', function (): void {
    $this->withoutVite();
    Storage::fake();
    $this->seed(MinistryPagesSeeder::class);

    $page = ContentPage::query()->where('slug', ContentPage::MINISTRY_OVERVIEW)->sole();
    $legacy = $page->content;
    expect($legacy[0]['attrs']['config'])->not->toHaveKey('title');
    $legacy[0]['attrs']['config']['title'] = ['ar' => 'نبذة عن الوزارة', 'en' => 'About the Ministry'];
    $legacy[0]['attrs']['preview'] = 'old-preview';
    $page->update(['content' => $legacy]);
    $blocks = collect($page->masonContent());
    expect($blocks[0]['attrs'])->not->toHaveKey('preview');
    expect($blocks[0]['attrs']['config'])->not->toHaveKey('title');
    expect($blocks)->toHaveCount(5)
        ->and(data_get($blocks->firstWhere('attrs.id', ValuesSection::getId()), 'attrs.config.items'))->toHaveCount(4);
    $visionImage = data_get($blocks->firstWhere('attrs.id', VisionSection::getId()), 'attrs.config.image');
    Storage::assertExists($visionImage);

    $this->get('/ministry')->assertOk()
        ->assertSeeInOrder(['<h2', 'عن الوزارة', '</h2>', 'ministry-prose'], false)
        ->assertSee('lang="ar" dir="rtl"', false)
        ->assertSeeTextInOrder([
            'عن الوزارة', 'كلمة معالي الوزير', 'السيرة الذاتية للوزير',
            'اختصاصات الوزارة', 'الهيكل التنظيمي', 'القطاعات والإدارات',
        ])
        ->assertSeeTextInOrder(['عن الوزارة', 'رؤيتنا', 'رسالتنا', 'قيمنا', 'سيادة القانون'])
        ->assertSee(Storage::url($visionImage), false)
        ->assertSee('href="'.url('/en/ministry').'"', false)
        ->assertDontSee('href="#section-', false)
        ->assertDontSee('<video', false);

    $this->get('/en/ministry')->assertOk()
        ->assertSeeInOrder(['<h2', 'The Ministry', '</h2>', 'ministry-prose'], false)
        ->assertSee('lang="en" dir="ltr"', false)
        ->assertSeeTextInOrder([
            'The Ministry', 'Message from the Minister', 'Minister’s Biography',
            'Ministry Responsibilities', 'Organizational Structure', 'Sectors and Departments',
        ])
        ->assertSeeTextInOrder(['The Ministry', 'Our vision', 'Our mission', 'Our values', 'Rule of law'])
        ->assertSeeText('represents the state')
        ->assertSee('href="'.url('/ministry').'"', false);

    $this->get('/ar/ministry')->assertRedirect('/ministry');
    $this->get('/en')->assertOk()->assertSee('href="'.url('/en/ministry').'"', false);

    $titles = ['ar' => 'تعريف الوزارة', 'en' => 'Ministry profile'];
    $page->update(['title' => $titles]);
    foreach ($titles as $locale => $title) {
        $this->get($locale === 'ar' ? '/ministry' : '/en/ministry')->assertOk()
            ->assertSeeInOrder(['<h1', $title, '</h1>', 'aria-current="page"', $title, '</a>', '<h2', $title, '</h2>'], false);
    }

    $page->update(['published' => false]);
    $this->seed(MinistryOverviewSeeder::class);
    $this->get('/ministry')->assertNotFound();
    expect($page->refresh()->published)->toBeFalse();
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
            'preset' => MinistryPage::Overview->value,
            'title' => ['ar' => 'الوزارة', 'en' => 'Ministry'],
            'summary' => ['ar' => 'وصف', 'en' => 'Description'],
            'published' => true,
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
                'title' => ['ar' => 'رؤية الوزارة', 'en' => 'Our vision'],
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
            ['title.en' => 'Ministry vision', 'body.en' => 'Updated vision'],
        )
        ->assertHasNoActionErrors()
        ->call('save')->assertHasNoFormErrors();

    $updatedBlock = $page->refresh()->content[0]['attrs']['config'];
    expect($updatedBlock['title'])->toEqual(['ar' => 'رؤية الوزارة', 'en' => 'Ministry vision'])
        ->and($updatedBlock['body'])->toBe(['ar' => 'نص الرؤية', 'en' => 'Updated vision'])
        ->and($updatedBlock['image'])->toBe($block['image']);

    $this->get('/admin/ministry-overview/'.$page->getRouteKey())->assertOk()->assertSee('The Ministry');
    $this->get('/en/ministry')->assertOk()->assertSeeTextInOrder(['Ministry vision', 'Updated vision']);

    Livewire::test(EditMinistryOverview::class, ['record' => $page->id])
        ->callAction(TestAction::make('handleBrick')->schemaComponent('content')->arguments([
            'id' => MissionSection::getId(), 'mode' => 'insert',
        ]), [
            'title' => ['ar' => 'رسالة الوزارة', 'en' => 'Ministry mission'],
            'body' => ['ar' => 'نص الرسالة', 'en' => 'Mission text'],
        ])->assertHasNoActionErrors()->call('save')->assertHasNoFormErrors();

    $this->get('/ministry')->assertOk()->assertSeeTextInOrder(['رؤية الوزارة', 'رسالة الوزارة', 'نص الرسالة']);
    $this->get('/en/ministry')->assertOk()->assertSeeTextInOrder(['Ministry vision', 'Ministry mission', 'Mission text']);
});

it('seeds primary ministry blocks without duplicate titles and preserves page edits on reseeding', function (): void {
    Storage::fake();
    $this->seed(MinistryPagesSeeder::class);

    foreach (MinistryPage::cases() as $kind) {
        if ($kind === MinistryPage::Overview) {
            continue;
        }

        $page = ContentPage::where('slug', $kind->value)->sole();
        expect($page->content[0]['attrs']['config'])->not->toHaveKey('title');
        $page->setTranslation('title', 'ar', 'عنوان محرر')->save();
    }

    $this->seed(MinistryPagesSeeder::class);
    expect(ContentPage::where('slug', '!=', MinistryPage::Overview->value)->get())
        ->toHaveCount(5)->each(fn ($page) => $page->title->toBe('عنوان محرر'));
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
        $this->get($path)->assertOk()->assertSee('lang="ar" dir="rtl"', false)
            ->assertSee('https://t.me/share/url?url='.rawurlencode(url($path)), false);
        $this->get('/en'.$path)->assertOk()->assertSee('lang="en" dir="ltr"', false)
            ->assertSee('href="'.url('/en'.$path).'"', false)
            ->assertSee('https://t.me/share/url?url='.rawurlencode(url('/en'.$path)), false)
            ->assertSee(Storage::url($iconPath), false)
            ->assertSee('aria-current="page"', false);
    }

    $this->get('/en/ministry/message')->assertSeeText('Welcome to the Ministry');
    $this->get('/en/ministry/biography')->assertSeeText('Education');
    $this->get('/en/ministry/mandates')->assertSeeText('Represent the state');
    $this->get('/en/ministry/organization')->assertSeeText('Ministry Council');
    $this->get('/en/ministry/departments')->assertSeeText('General Directorate of Data processing')->assertDontSeeText('Ministry Council');
});

it('edits the legacy organizational chart as ordered bilingual offices, sectors and departments', function (): void {
    $this->withoutVite();
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Editor', 'email' => 'chart@example.test', 'password' => 'test-password']);
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD);

    $page = ContentPage::create([
        'slug' => MinistryPage::Organization->value, 'title' => ['ar' => 'الهيكل'], 'published' => true,
        'content' => [['type' => 'masonBrick', 'attrs' => ['id' => 'ministry-section', 'config' => [
            'layout' => 'organization',
            'title' => ['ar' => 'هيكل الوزارة', 'en' => 'Structure'],
            'body' => ['ar' => "الوزير\r\n\r\nمجلس الوزارة\r\nمكتب الوزير", 'en' => "Minister\nCouncil\nOffice"],
            'items' => [[
                'title' => ['ar' => 'القطاع الأول', 'en' => 'First sector'],
                'body' => ['ar' => "التشريع\nالإفتاء", 'en' => "Legislation\nOpinions"],
            ]],
        ]]]],
    ]);
    $this->get('/ministry/organization')->assertOk()->assertSeeTextInOrder(['مجلس الوزارة', 'التشريع', 'الإفتاء', 'مكتب الوزير']);
    $config = $page->masonContent()[0]['attrs']['config'];
    expect($config['head'])->toBe(['ar' => 'الوزير', 'en' => 'Minister'])
        ->and($config['leadership'][0]['name'])->toBe(['ar' => 'مجلس الوزارة', 'en' => 'Council'])
        ->and($config['leadership'][0]['sectors'][0]['units'][1]['name'])->toBe(['ar' => 'الإفتاء', 'en' => 'Opinions']);

    $sector = $config['leadership'][0]['sectors'][0];
    $sector['units'] = array_reverse($sector['units']);
    $sector['units'][] = ['name' => ['ar' => 'العقود'], 'children' => [['name' => ['ar' => 'مراجعة العقود', 'en' => 'Contract review']]]];
    Livewire::test(EditMinistryOverview::class, ['record' => $page->id])
        ->callAction(TestAction::make('handleBrick')->schemaComponent('content')->arguments([
            'id' => OrganizationSection::getId(), 'mode' => 'edit', 'blockIndex' => 0, 'config' => $config,
        ]), [
            'head.en' => 'The Minister',
            'leadership' => [
                [...$config['leadership'][1], 'sectors' => [['title' => ['ar' => 'قطاع جديد', 'en' => 'New sector']]]],
                [...$config['leadership'][0], 'sectors' => [$sector]],
            ],
        ])->assertHasNoActionErrors()->call('save')->assertHasNoFormErrors();

    $saved = $page->refresh()->content[0]['attrs']['config'];
    expect($saved)->not->toHaveKey('body')
        ->and($saved['head'])->toBe(['ar' => 'الوزير', 'en' => 'The Minister'])
        ->and($saved)->not->toHaveKey('items')
        ->and($saved['leadership'][1]['name'])->toBe($config['leadership'][0]['name'])
        ->and($saved['leadership'][1]['sectors'][0]['units'][2]['name']['en'] ?? null)->toBeNull()
        ->and($page->masonContent()[0]['attrs']['config'])->toBe($saved);
    $this->get('/ministry/organization')->assertOk()
        ->assertSeeTextInOrder(['الوزير', 'مكتب الوزير', 'قطاع جديد', 'مجلس الوزارة', 'القطاع الأول', 'الإفتاء', 'التشريع', 'العقود']);
    $this->get('/en/ministry/organization')->assertOk()
        ->assertSeeTextInOrder(['The Minister', 'Office', 'New sector', 'Council', 'First sector', 'Opinions', 'Legislation', 'العقود']);

    $editor = Livewire::test(EditMinistryOverview::class, ['record' => $page->id])
        ->mountAction(TestAction::make('handleBrick')->schemaComponent('content')->arguments([
            'id' => OrganizationSection::getId(), 'mode' => 'edit', 'blockIndex' => 0, 'config' => $saved,
        ]));
    $offices = $editor->get('mountedActions.0.data.leadership');
    [$office, $council] = array_keys($offices);
    $editor->callAction(TestAction::make('moveSector')->schemaComponent("leadership.{$council}.sectors")
        ->arguments(['item' => array_key_first($offices[$council]['sectors'])]), ['office' => $office])
        ->assertHasNoActionErrors()->callMountedAction()->assertHasNoActionErrors()
        ->call('save')->assertHasNoFormErrors();

    $moved = $page->refresh()->masonContent()[0]['attrs']['config']['leadership'];
    expect($moved[1]['sectors'])->toBeEmpty()
        ->and($moved[0]['sectors'][1])->toEqual($saved['leadership'][1]['sectors'][0]);
    $this->get('/en/ministry/organization')->assertOk()
        ->assertSeeTextInOrder(['Office', 'New sector', 'First sector', 'Opinions', 'Legislation', 'العقود', 'Council']);

    $editor = Livewire::test(EditMinistryOverview::class, ['record' => $page->id])
        ->mountAction(TestAction::make('handleBrick')->schemaComponent('content')->arguments([
            'id' => OrganizationSection::getId(), 'mode' => 'edit', 'blockIndex' => 0,
            'config' => $page->masonContent()[0]['attrs']['config'],
        ]));
    $offices = $editor->get('mountedActions.0.data.leadership');
    $office = array_key_first($offices);
    [$target, $source] = array_keys($offices[$office]['sectors']);
    $unit = array_key_last($offices[$office]['sectors'][$source]['units']);
    $editor->callAction(TestAction::make('moveDepartment')->schemaComponent("leadership.{$office}.sectors.{$source}.units")
        ->arguments(['item' => $unit]), ['sector' => $office.':'.$target])
        ->assertHasNoActionErrors()->callMountedAction()->assertHasNoActionErrors()
        ->call('save')->assertHasNoFormErrors();

    $sectors = $page->refresh()->masonContent()[0]['attrs']['config']['leadership'][0]['sectors'];
    expect($sectors[1]['units'])->toHaveCount(2)
        ->and($sectors[0]['units'][0]['children'][0]['name']['en'])->toBe('Contract review');
    $this->get('/en/ministry/organization')->assertOk()->assertSeeTextInOrder(['New sector', 'Contract review', 'First sector']);
});

it('requires Arabic names when adding an organizational chart', function (): void {
    $this->withoutVite();
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Editor', 'email' => 'chart-create@example.test', 'password' => 'test-password']);
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD);

    Livewire::test(CreateMinistryOverview::class)
        ->fillForm(['preset' => MinistryPage::Organization->value, 'title.ar' => 'الهيكل'])
        ->callAction(TestAction::make('handleBrick')->schemaComponent('content')->arguments([
            'id' => OrganizationSection::getId(), 'mode' => 'insert',
        ]), [
            'leadership' => [[
                'name' => ['en' => 'Council'],
                'sectors' => [['title' => ['en' => 'Sector'], 'units' => [['name' => ['en' => 'Office']]]]],
            ]],
        ])->assertHasActionErrors(['head.ar', 'leadership.0.name.ar', 'leadership.0.sectors.0.title.ar', 'leadership.0.sectors.0.units.0.name.ar'])
        ->fillForm([
            'head.ar' => 'الوزير', 'leadership.0.name.ar' => 'المجلس',
            'leadership.0.sectors.0.title.ar' => 'القطاع', 'leadership.0.sectors.0.units.0.name.ar' => 'الإدارة',
        ])->callMountedAction()->assertHasNoActionErrors()->call('create')->assertHasNoFormErrors();

    expect(ContentPage::sole()->masonContent()[0]['attrs']['config']['leadership'][0]['sectors'][0]['units'][0]['name'])
        ->toEqual(['ar' => 'الإدارة', 'en' => 'Office']);
});

it('merges legacy biography sections into one bilingual rich editor without duplicating content', function (): void {
    $this->withoutVite();
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Editor', 'email' => 'bio@example.test', 'password' => 'test-password']);
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD);

    $page = ContentPage::create([
        'slug' => 'profile', 'title' => ['ar' => 'التعريف'], 'published' => true,
        'content' => [['type' => 'masonBrick', 'attrs' => ['id' => BiographySection::getId(), 'config' => [
            'title' => ['ar' => 'السيرة'],
            'body' => ['ar' => "مقدمة السيرة\r\n\r\nالسطر الأول\r\nالسطر الثاني", 'en' => 'Introduction'],
            'items' => [['title' => ['ar' => 'التعليم'], 'body' => ['ar' => '<ol><li><p>درجة <strong>الماجستير</strong></p></li></ol>']]],
        ]]]],
    ]);

    $this->get('/ministry/profile')->assertOk()->assertSee('<strong>مقدمة السيرة</strong></p><p>السطر الأول<br', false);
    Livewire::test(EditMinistryOverview::class, ['record' => $page->id])
        ->callAction(TestAction::make('handleBrick')->schemaComponent('content')->arguments([
            'id' => BiographySection::getId(), 'mode' => 'edit', 'blockIndex' => 0,
            'config' => $page->masonContent()[0]['attrs']['config'],
        ]), [
            'body.en' => '<h3>Background</h3><p>New <em>introduction</em></p><p><a href="https://example.test/degree">Degree</a></p>',
        ])->assertHasNoActionErrors()->call('save')->assertHasNoFormErrors();

    $config = $page->refresh()->masonContent()[0]['attrs']['config'];
    expect($config['body']['ar'])->toContain('<strong>مقدمة السيرة</strong>', 'السطر الأول<br')
        ->and($config['body']['ar'])->toContain('<h3>التعليم</h3>', '<ol>', '<strong>الماجستير</strong>')
        ->and(substr_count($config['body']['ar'], 'التعليم'))->toBe(1)
        ->and($config)->not->toHaveKey('items');
    $this->get('/ministry/profile')->assertOk()->assertSee('<strong>الماجستير</strong>', false);
    $this->get('/en/ministry/profile')->assertOk()->assertSee('<h3>Background</h3>', false)
        ->assertSee('<em>introduction</em>', false)->assertSee('href="https://example.test/degree"', false);
});

it('renders only safe rich markup in ministry blocks and keeps structured lists as text', function (): void {
    $this->withoutVite();
    $unsafe = '<p onclick="badClick()">نص <strong>بارز</strong><script>badScript()</script><a href="javascript:badLink()">رابط</a></p>';
    $blocks = [
        ['layout' => 'text', 'body' => ['ar' => "أول\n\n<em>حرفي</em>", 'en' => '<h2>Heading</h2>']],
        ['layout' => 'portrait', 'body' => ['ar' => '<blockquote>اقتباس</blockquote>'.$unsafe]],
        ['layout' => 'biography', 'body' => ['ar' => '<p>تقديم</p><p>تفاصيل</p>'], 'items' => [['body' => ['ar' => $unsafe]]]],
        ['layout' => 'numbered', 'body' => ['ar' => "أول بند\n<strong>ثاني بند</strong>"]],
    ];
    ContentPage::create([
        'slug' => 'formatted', 'title' => ['ar' => 'صفحة'], 'published' => true,
        'content' => array_map(MinistrySection::block(...), $blocks),
    ]);

    $this->get('/ministry/formatted')->assertOk()->assertSee('<p>أول</p><p>&lt;em&gt;حرفي&lt;/em&gt;</p>', false)
        ->assertSee('<blockquote>اقتباس</blockquote>', false)->assertSee('<strong>بارز</strong>', false)
        ->assertSee('<p>تقديم</p><p>تفاصيل</p>', false)->assertSee('<strong>ثاني بند</strong>')
        ->assertDontSee('badClick')->assertDontSee('badScript')->assertDontSee('badLink');
    $this->get('/en/ministry/formatted')->assertOk()->assertSee('<h2>Heading</h2>', false);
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
        'published' => true,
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

it('creates, edits, orders and publishes custom bilingual pages alongside all six originals', function (): void {
    $this->withoutVite();
    Storage::fake();
    $this->seed(MinistryPagesSeeder::class);
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Editor', 'email' => 'custom@example.test', 'password' => 'test-password']);
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD);

    Livewire::test(ListMinistryOverview::class)->assertActionVisible('create');
    $form = Livewire::test(CreateMinistryOverview::class)
        ->assertSee('ministry-text')->assertDontSee('ministry-empty')
        ->assertFormFieldIsHidden('preset')
        ->fillForm(['title' => ['ar' => 'تاريخ الوزارة', 'en' => 'Our history']]);

    foreach (['message', 'minister-message', 'ministry-overview', 'bad/path', 'bad?slug', 'two words'] as $invalid) {
        $form->fillForm(['slug' => $invalid])->call('create')->assertHasFormErrors(['slug']);
    }

    $form->fillForm([
        'slug' => 'our-history',
        'summary' => ['ar' => 'ملخص التاريخ', 'en' => 'History summary'],
        'icon_path' => UploadedFile::fake()->createWithContent('history.svg',
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><circle cx="10" cy="10" r="8"/></svg>'),
    ])->callAction(
        TestAction::make('handleBrick')->schemaComponent('content')->arguments([
            'id' => TextSection::getId(), 'mode' => 'insert',
        ]),
        ['body' => ['ar' => '<p><strong>بداية العمل</strong></p>', 'en' => '<p><em>The early years</em></p>']],
    )->assertHasNoActionErrors()->call('create')->assertHasNoFormErrors();

    $page = ContentPage::where('slug', 'our-history')->sole();
    expect($page->published)->toBeFalse()->and($page->sort_order)->toBe(7);
    $text = $page->masonContent()[0]['attrs']['config'];
    expect($text)->not->toHaveKey('title');
    expect(TextSection::toHtml($text))->not->toContain('<h2');
    Storage::assertExists($page->icon_path);
    $this->get('/ministry/our-history')->assertNotFound();
    $this->get('/en/ministry')->assertDontSee('our-history')->assertDontSeeText('Our history');

    Livewire::test(CreateMinistryOverview::class)
        ->fillForm(['title.ar' => 'نسخة', 'slug' => 'our-history'])
        ->call('create')->assertHasFormErrors(['slug' => 'unique']);

    Livewire::test(EditMinistryOverview::class, ['record' => $page->id])
        ->assertSee('ministry-text')->assertDontSee('ministry-empty')
        ->fillForm(['published' => true, 'title.en' => 'Our journey'])
        ->call('save')->assertHasNoFormErrors();

    $ids = ContentPage::query()->whereKeyNot($page->id)->orderBy('sort_order')->pluck('id');
    Livewire::test(ListMinistryOverview::class)->assertCanSeeTableRecords([$page])
        ->call('toggleTableReordering')->call('reorderTable', [$page->id, ...$ids])->assertHasNoErrors();
    expect($page->refresh()->sort_order)->toBe(1);
    $this->get('/admin/ministry-overview/'.$page->id)->assertOk()->assertSee('/ministry/our-history');
    $this->get('/ministry/our-history')->assertOk()->assertSeeText('تاريخ الوزارة')
        ->assertSeeText('ملخص التاريخ')->assertSee('<strong>بداية العمل</strong>', false)->assertSee('/en/ministry/our-history');
    $this->get('/en/ministry/our-history')->assertOk()->assertSeeText('History summary')
        ->assertSee('<em>The early years</em>', false)->assertSee(Storage::url($page->icon_path), false)
        ->assertSeeTextInOrder(['Our journey', 'The Ministry']);
    $this->get('/en')->assertSee('href="'.url('/en/ministry/our-history').'"', false);

    $original = ContentPage::where('slug', ContentPage::MINISTRY_OVERVIEW)->sole();
    Livewire::test(EditMinistryOverview::class, ['record' => $original->id])
        ->assertFormFieldIsHidden('slug')->set('data.slug', 'replaced')->call('save')->assertHasNoFormErrors();
    expect($original->refresh()->slug)->toBe(ContentPage::MINISTRY_OVERVIEW);
    $this->get('/ministry/ministry-overview')->assertNotFound();
    $this->get('/en/ministry/minister-message')->assertNotFound();
});

it('keeps saved menu links attached when a custom slug changes and hides unpublished destinations', function (): void {
    $this->withoutVite();
    $page = ContentPage::create(['title' => ['ar' => 'صفحة جديدة'], 'slug' => 'first-url', 'published' => true]);
    $link = ['kind' => 'internal', 'label' => ['ar' => 'رابط الصفحة', 'en' => 'Custom ministry link'], 'route' => $page->navigationKey()];
    SiteSettings::save('navigation', [
        'header_menu' => [$link],
        'footer_menu' => [['label' => ['ar' => 'عن الوزارة'], 'children' => [$link]]],
    ]);

    expect(SiteNavigation::destinations())->toHaveKey($page->navigationKey());
    $this->get('/en')->assertSee('/en/ministry/first-url');
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Editor', 'email' => 'rename@example.test', 'password' => 'test-password']);
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD);
    Livewire::test(EditMinistryOverview::class, ['record' => $page->id])
        ->fillForm(['slug' => 'صفحة-جديدة'])->call('save')->assertHasNoFormErrors();
    expect($page->refresh()->getTranslations('title'))->toBe(['ar' => 'صفحة جديدة']);
    $this->get('/en/ministry/first-url')->assertNotFound();
    $path = '/en/ministry/'.rawurlencode('صفحة-جديدة');
    $this->get($path)->assertOk()->assertSeeText('صفحة جديدة')->assertSeeText('Custom ministry link');
    $this->get('/en')->assertSee($path, false);
    $page->update(['published' => false]);
    $this->get($path)->assertNotFound();
    $this->get('/en')->assertDontSeeText('Custom ministry link')->assertDontSee($path, false);
});

it('keeps gallery and video blocks after the text inside the shared article', function (string $slug, string $path): void {
    $this->withoutVite();
    ContentPage::create([
        'slug' => $slug,
        'title' => ['ar' => 'صفحة الاختبار', 'en' => 'Test page'],
        'published' => true,
        'content' => [
            MinistrySection::block(['layout' => 'gallery', 'photos' => ['content-pages/preview.webp', 'content-pages/second.webp']]),
            MinistrySection::block(['layout' => 'text', 'body' => ['ar' => 'الفصل الأول', 'en' => 'First chapter']]),
            MinistrySection::block(['layout' => 'video', 'video_source' => 'upload', 'video' => 'content-pages/clip.mp4']),
            MinistrySection::block(['layout' => 'video', 'video_source' => 'youtube', 'youtube_id' => 'M7lc1UVf-VE']),
            MinistrySection::block(['layout' => 'text', 'body' => ['ar' => 'الفصل الثاني', 'en' => 'Second chapter']]),
        ],
    ]);
    foreach (['' => ['الفصل الأول', 'الفصل الثاني'], '/en' => ['First chapter', 'Second chapter']] as $prefix => $text) {
        $this->get($prefix.'/ministry/'.$path)->assertOk()->assertSeeInOrder([
            '<article', ...$text, 'data-news-carousel', 'content-pages/preview.webp', 'openPhoto(', 'data-news-carousel', 'data-single-preview', 'content-pages/clip.mp4', 'youtube.com/embed/M7lc1UVf-VE',
            'https://t.me/share/url', '</article>',
        ], false);
    }
})->with([['custom-media', 'custom-media'], ['minister-biography', 'biography']]);

it('edits existing ministry mandates as lists and preserves the other language', function (): void {
    $this->withoutVite();
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Editor', 'email' => 'lists@example.test', 'password' => 'test-password']);
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD);
    $page = ContentPage::create([
        'slug' => MinistryPage::Mandates->value, 'title' => ['ar' => 'اختصاصات الوزارة'], 'published' => true,
        'content' => [['type' => 'masonBrick', 'attrs' => ['id' => NumberedListSection::getId(), 'config' => [
            'title' => ['ar' => 'الاختصاصات'],
            'body' => ['ar' => "الأول\r\n\r\nالثاني", 'en' => "One\nTwo"],
        ]]]],
    ]);
    $config = $page->masonContent()[0]['attrs']['config'];
    expect($config['body']['ar'])->toBe('<ol><li><p>الأول</p></li><li><p>الثاني</p></li></ol>');
    Livewire::test(EditMinistryOverview::class, ['record' => $page->getRouteKey()])
        ->callAction(TestAction::make('handleBrick')->schemaComponent('content')->arguments([
            'id' => NumberedListSection::getId(), 'mode' => 'edit', 'blockIndex' => 0, 'config' => $config,
        ]), ['body.ar' => '<ul><li><p>نقطة</p></li></ul>'])
        ->assertHasNoActionErrors()->call('save')->assertHasNoFormErrors();
    expect($page->refresh()->masonContent()[0]['attrs']['config']['title'])->toBe($config['title']);
    $this->get('/ministry/mandates')->assertOk()->assertSeeInOrder(['<h2', 'اختصاصات الوزارة', '</h2>', '<ul>'], false)->assertDontSeeText('الاختصاصات')->assertSee('<ul><li><p>نقطة</p></li></ul>', false);
    $this->get('/en/ministry/mandates')->assertOk()->assertSee('<ol><li><p>One</p></li><li><p>Two</p></li></ol>', false);
});
