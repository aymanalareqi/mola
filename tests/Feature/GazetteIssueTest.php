<?php

use App\Filament\Resources\GazetteIssues\Pages\CreateGazetteIssue;
use App\Filament\Resources\GazetteIssues\Pages\EditGazetteIssue;
use App\Models\Admin;
use App\Models\GazetteIssue;
use Database\Seeders\GazetteIssueSeeder;
use Database\Seeders\HomeQuickLinkSeeder;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('links the archive from the homepage and filters published issues without exposing PDFs', function (): void {
    $this->withoutVite();
    $this->travelTo(now()->setDate(2026, 12, 17));
    Storage::fake();
    Storage::fake('local');
    $this->seed([GazetteIssueSeeder::class, HomeQuickLinkSeeder::class]);

    $sample = GazetteIssue::query()->findOrFail(1);
    Storage::assertExists($sample->cover_path);
    $sample->update(['pdf_path' => 'gazette/issues/private-sample.pdf']);
    Storage::disk('local')->put($sample->pdf_path, '%PDF-1.4');

    foreach ([
        ['slug' => 'today', 'issue_number' => '216', 'published_on' => today()],
        ['slug' => 'past-year', 'issue_number' => '100-A', 'published_on' => '2025-11-01'],
        ['slug' => 'future', 'issue_number' => '217', 'published_on' => today()->addDay()],
        ['slug' => 'inactive', 'issue_number' => '218', 'published_on' => today(), 'is_active' => false],
        ['slug' => 'undated', 'issue_number' => '219', 'published_on' => null],
    ] as $attributes) {
        GazetteIssue::query()->create([
            'title' => ['ar' => 'بيانات العدد', 'en' => 'Extra issue'],
            'is_active' => true,
            ...$attributes,
        ]);
    }

    foreach (['', '/en'] as $prefix) {
        $this->get($prefix === '' ? '/' : $prefix)->assertOk()
            ->assertSee('href="'.url($prefix.'/gazette').'"', false)
            ->assertDontSee('id="home-gazette-title"', false)
            ->assertDontSee(Storage::url(GazetteIssue::query()->findOrFail(4)->cover_path), false);

        $this->get($prefix.'/gazette/sections/about')->assertOk()
            ->assertSee('images/mola/site/gazette/about.webp')
            ->assertSee('href="'.url($prefix.'/gazette').'"', false)
            ->assertSee('href="'.url($prefix.'/publications').'"', false);
    }

    $this->get('/en/gazette')->assertOk()
        ->assertSeeTextInOrder(['Issue number: 216', 'Issue number: 215', 'Issue number: 214'])
        ->assertDontSeeText('Issue number: 217');

    $this->get('/en/gazette?q=212&year=2026&month=11')->assertOk()
        ->assertSeeText($sample->getTranslation('title', 'en'))
        ->assertSee('href="'.url('/en/gazette/'.$sample->slug.'?purchase=1').'"', false)
        ->assertDontSee(Storage::url($sample->cover_path), false)
        ->assertDontSeeText('Issue number: 213')
        ->assertDontSeeText('Issue number: 100-A');
    $this->get('/en/gazette?year=2025&month=11')->assertOk()
        ->assertSeeText('Issue number: 100-A')
        ->assertDontSeeText('Issue number: 212');

    $this->get('/gazette/'.$sample->slug)->assertOk()
        ->assertSee('lang="ar" dir="rtl"', false)
        ->assertSeeText($sample->title)
        ->assertSee(Storage::url($sample->cover_path), false)
        ->assertSee('href="'.url('/en/gazette/'.$sample->slug).'"', false)
        ->assertDontSee('private-sample.pdf');

    foreach (['future', 'inactive', 'undated'] as $hidden) {
        $this->get('/en/gazette/'.$hidden)->assertNotFound();
    }
    $this->get('/uploads/gazette/issues/private-sample.pdf')->assertNotFound();

    $this->seed(GazetteIssueSeeder::class);
    expect($sample->refresh()->pdf_path)->toBe('gazette/issues/private-sample.pdf');
});

it('manages bilingual issues through Shield and stores PDFs only on the private disk', function (): void {
    Storage::fake();
    Storage::fake('local');
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();

    $admin = Admin::create([
        'name' => 'Gazette editor',
        'email' => 'gazette-editor@example.test',
        'password' => 'a-test-password',
    ]);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD)->get('/admin/gazette-issues')->assertForbidden();
    $admin->givePermissionTo(Permission::findOrCreate('ViewAny:GazetteIssue', Admin::GUARD));
    $this->get('/admin/gazette-issues')->assertOk();
    $this->get('/admin/gazette-issues/create')->assertForbidden();

    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $form = [
        'issue_number' => '001-A',
        'slug' => 'sample-issue-a',
        'title' => ['ar' => 'العدد الأول', 'en' => 'First issue'],
        'description' => ['ar' => 'وصف العدد', 'en' => 'Issue description'],
        'is_active' => true,
    ];

    Livewire::test(CreateGazetteIssue::class)->fillForm($form)->call('create')
        ->assertHasFormErrors(['published_on' => 'required']);

    Livewire::test(CreateGazetteIssue::class)
        ->fillForm([
            ...$form,
            'published_on' => today()->toDateString(),
            'cover_path' => UploadedFile::fake()->image('gazette.webp'),
            'pdf_path' => UploadedFile::fake()->createWithContent('gazette.pdf', "%PDF-1.4\n%%EOF"),
        ])
        ->call('create')->assertHasNoFormErrors();

    $issue = GazetteIssue::sole();
    Storage::assertExists($issue->cover_path);
    Storage::disk('local')->assertExists($issue->pdf_path);
    Storage::assertMissing($issue->pdf_path);

    Livewire::test(EditGazetteIssue::class, ['record' => $issue->getKey()])
        ->fillForm(['title.en' => 'First Gazette issue'])
        ->call('save')->assertHasNoFormErrors();

    expect($issue->refresh()->getTranslations('title'))->toBe(['ar' => 'العدد الأول', 'en' => 'First Gazette issue'])
        ->and($issue->issue_number)->toBe('001-A');

    $this->get('/admin/gazette-issues/'.$issue->getKey())->assertOk()->assertSee('First Gazette issue');
});
