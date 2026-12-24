<?php

use App\Enums\PublicationType;
use App\Filament\Resources\Publications\Pages\ManagePublications;
use App\Filament\Resources\Publications\PublicationResource;
use App\Models\Admin;
use App\Models\Publication;
use Database\Seeders\PublicationExampleSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('lists visible publications by type and authorizes each PDF on download', function (): void {
    Storage::fake('local');
    $path = Publication::FILE_DIRECTORY.'/study.pdf';
    Storage::disk('local')->put($path, '%PDF-1.7');
    Storage::disk('local')->put('gazette/issues/private.pdf', '%PDF-1.7');

    $research = [
        'type' => PublicationType::Research,
        'slug' => 'arabic-research',
        'title' => ['ar' => 'منهجية البحث العلمي'],
        'summary' => ['ar' => 'دراسة في منهجية البحث'],
        'published_at' => now()->subDay(),
        'file_path' => $path,
    ];

    Publication::create($research);
    Publication::create([...$research, 'type' => PublicationType::Guides, 'slug' => 'drafting', 'title' => ['ar' => 'دليل الصياغة', 'en' => 'Drafting guide']]);
    Publication::create([...$research, 'slug' => 'draft', 'title' => ['ar' => 'إصدار مسودة'], 'published_at' => null]);
    Publication::create([...$research, 'slug' => 'scheduled', 'title' => ['ar' => 'إصدار مجدول'], 'published_at' => now()->addDay()]);
    Publication::create([...$research, 'slug' => 'wrong-folder', 'title' => ['ar' => 'إصدار دون ملف معتمد'], 'file_path' => 'gazette/issues/private.pdf', 'summary' => null]);

    $this->get('/publications')
        ->assertOk()
        ->assertSeeText('الدراسات والأبحاث')
        ->assertSeeText('منهجية البحث العلمي')
        ->assertDontSeeText('دليل الصياغة')
        ->assertDontSeeText('إصدار مسودة')
        ->assertDontSeeText('إصدار مجدول')
        ->assertSee('/publications/arabic-research/pdf')
        ->assertDontSee('/publications/wrong-folder/pdf');

    $this->get('/en/publications?'.http_build_query(['q' => 'منهجية']))
        ->assertOk()->assertSeeText('Studies and research')->assertSeeText('منهجية البحث العلمي')
        ->assertDontSeeText('إصدار دون ملف معتمد');
    $this->get('/en/publications/guides?q=drafting')
        ->assertOk()->assertSeeText('Drafting guide')->assertDontSeeText('منهجية البحث العلمي');
    $this->get('/publications?q=no-results')->assertOk()->assertSeeText('لم نجد إصدارات تطابق بحثك.');

    $this->get('/publications/archive')->assertOk()
        ->assertSeeText('أرشيف الإصدارات')
        ->assertSeeText('منهجية البحث العلمي')->assertSeeText('دليل الصياغة')
        ->assertDontSeeText('إصدار مسودة')->assertDontSeeText('إصدار مجدول')
        ->assertSee('/publications/arabic-research/pdf');
    $this->get('/en/publications/archive?q=drafting')->assertOk()
        ->assertSeeText('Publications archive')->assertSeeText('Drafting guide')
        ->assertDontSeeText('منهجية البحث العلمي')
        ->assertSee('/en/publications/drafting/pdf');

    $this->get('/publications/arabic-research/pdf')->assertOk()->assertDownload('arabic-research.pdf');
    $this->get('/en/publications/drafting/pdf')->assertOk()->assertDownload('drafting.pdf');
    $this->get('/publications/draft/pdf')->assertNotFound();
    $this->get('/publications/scheduled/pdf')->assertNotFound();
    $this->get('/publications/wrong-folder/pdf')->assertNotFound();
    Storage::disk('local')->delete($path);
    $this->get('/publications/arabic-research/pdf')->assertNotFound();
});

it('seeds downloadable PDFs for existing example publications and preserves editor uploads', function (): void {
    Storage::fake('uploads');
    $privateDisk = Storage::fake('local');
    $existing = Publication::create([
        'slug' => 'study-methodology',
        'type' => PublicationType::Research,
        'title' => ['ar' => 'عنوان محرر'],
        'published_at' => now()->subDay(),
    ]);

    $this->seed(PublicationExampleSeeder::class);

    expect(Publication::count())->toBe(6)
        ->and($existing->refresh()->getTranslation('title', 'ar'))->toBe('عنوان محرر');

    foreach (Publication::all() as $publication) {
        $path = Publication::FILE_DIRECTORY.'/'.$publication->slug.'.pdf';
        expect($publication->downloadablePath())->toBe($path)
            ->and($privateDisk->get($path))->toStartWith('%PDF-');
    }
    $this->get('/publications/archive')->assertOk()->assertSee('/publications/study-methodology/pdf');
    $this->get('/en/publications/guide-annual-report/pdf')->assertDownload('guide-annual-report.pdf');

    $replacement = Publication::FILE_DIRECTORY.'/editor-upload.pdf';
    $privateDisk->put($replacement, '%PDF-1.7');
    $existing->update(['file_path' => $replacement]);

    $this->seed(PublicationExampleSeeder::class);

    expect(Publication::count())->toBe(6)->and($existing->fresh()->downloadablePath())->toBe($replacement);
});

it('uses separate admin tabs and applies Shield permissions to editing publications', function (): void {
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Editor', 'email' => 'publication-editor@example.test', 'password' => 'test-editor-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD)->get(PublicationResource::getUrl())->assertForbidden();
    $admin->givePermissionTo(Permission::findOrCreate('ViewAny:Publication', Admin::GUARD));

    $research = Publication::create([
        'type' => PublicationType::Research,
        'slug' => 'research',
        'title' => ['ar' => 'بحث تجريبي'],
    ]);

    $this->get(PublicationResource::getUrl())->assertOk();
    Livewire::test(ManagePublications::class)->assertCanSeeTableRecords([$research])->assertActionHidden('create');
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));

    $table = Livewire::withQueryParams(['tab' => PublicationType::Guides->value])->test(ManagePublications::class)
        ->assertCanNotSeeTableRecords([$research])
        ->mountAction('create')
        ->assertActionDataSet(['type' => PublicationType::Guides])
        ->setActionData(['slug' => 'guide', 'title' => ['ar' => 'دليل تجريبي', 'en' => 'Example guide']])
        ->callMountedAction()
        ->assertHasNoActionErrors();

    $guide = Publication::where('slug', 'guide')->sole();
    expect($guide->type)->toBe(PublicationType::Guides)->and($guide->published_at)->toBeNull();

    $table->assertCanSeeTableRecords([$guide])
        ->mountAction(TestAction::make('view')->table($guide))->assertSee('دليل تجريبي')
        ->unmountAction()
        ->callAction(TestAction::make('edit')->table($guide), ['title.en' => 'Revised guide'])
        ->assertHasNoActionErrors();

    expect($guide->refresh()->getTranslations('title'))->toEqual(['ar' => 'دليل تجريبي', 'en' => 'Revised guide']);
});
