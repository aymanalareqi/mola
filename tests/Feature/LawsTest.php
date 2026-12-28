<?php

use App\Filament\Resources\Laws\LawResource;
use App\Filament\Resources\Laws\Pages\CreateLaw;
use App\Filament\Resources\Laws\Pages\EditLaw;
use App\Filament\Resources\Laws\RelationManagers\LawChaptersRelationManager;
use App\Filament\Resources\Laws\Resources\LawChapters\LawChapterResource;
use App\Models\Admin;
use App\Models\LegalDocument;
use App\Models\LegislationCategory;
use App\Models\Organization;
use Database\Seeders\LawExampleSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

it('lists published laws with combined filters and serves localized articles and PDFs', function (): void {
    $this->withoutVite();
    $this->seed(LawExampleSeeder::class);
    Storage::fake('local');
    $serviceLaw = LegalDocument::where('slug', 'government-services-example')->sole();
    $serviceLaw->update(['pdf_path' => 'laws/government-services.pdf']);
    Storage::disk('local')->put('laws/government-services.pdf', '%PDF-1.4');
    LegalDocument::create(['slug' => LegalDocument::CONSTITUTION, 'title' => ['ar' => 'الدستور الاختباري'], 'published' => true]);
    $draft = $serviceLaw->replicate()->fill(['slug' => 'draft', 'title' => ['ar' => 'مسودة محفوظة'], 'published' => false]);
    $draft->save();

    $this->get('/legislation/laws')->assertOk()->assertSeeText('قانون تنظيم الخدمات الحكومية')
        ->assertDontSeeText('مسودة محفوظة')->assertDontSeeText('الدستور الاختباري');
    $this->get('/en/legislation/laws?'.http_build_query([
        'q' => 'services', 'authority' => $serviceLaw->issuing_organization_id,
        'year' => 2024, 'category' => $serviceLaw->category_id,
    ]))->assertOk()->assertSeeText('Government Services Regulation Law')->assertDontSeeText('Human Resources Management Law');
    $this->get('/legislation/laws?year=2022&q=12')->assertOk()->assertSeeText('لا توجد قوانين مطابقة.');
    $article = $serviceLaw->sections()->firstOrFail()->articles()->firstOrFail();
    $article->setTranslation('body', 'en', '<p>A <strong>public</strong> service</p><ol><li>Definitions</li></ol>')->save();
    $this->get('/en/legislation/laws/government-services-example')->assertOk()
        ->assertSeeText('General Provisions')->assertSeeText('Definitions')
        ->assertSee('id="article-'.$article->id.'"', false)->assertSee('<strong>public</strong>', false)
        ->assertSee('<ol><li>Definitions</li></ol>', false);
    $this->get('/en/legislation/laws/government-services-example/pdf')->assertDownload('government-services-example.pdf');
    $this->get('/legislation/laws/draft')->assertNotFound();
    $this->get('/legislation/laws/draft/pdf')->assertNotFound();
    $this->get('/legislation/laws/constitution')->assertNotFound();
});

it('manages laws with editable category records and isolates chapters from other documents', function (): void {
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Law editor', 'email' => 'law-editor@example.test', 'password' => 'test-editor-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD)->get('/admin/laws')->assertForbidden();
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $authority = Organization::create(['name' => ['ar' => 'جهة اختبار', 'en' => 'Test authority']]);
    $constitution = LegalDocument::create(['slug' => LegalDocument::CONSTITUTION, 'title' => ['ar' => 'دستور الاختبار']]);
    $foreignChapter = $constitution->sections()->create(['number' => 1, 'title' => ['ar' => 'باب الدستور']]);

    $create = Livewire::test(CreateLaw::class)
        ->callAction(TestAction::make('createOption')->schemaComponent('category_id'), [
            'name' => ['ar' => 'تصنيف اختبار', 'en' => 'Test category'],
        ])->assertHasNoActionErrors();
    $category = LegislationCategory::sole();

    $agreementCategory = LegislationCategory::create([
        'catalog' => 'agreements',
        'name' => ['ar' => 'تصنيف اتفاقية'],
    ]);

    $create->fillForm([
        'category_id' => $agreementCategory->id,
        'title' => ['ar' => 'قانون تجريبي', 'en' => 'Example law'],
        'slug' => 'example-law',
        'issuing_organization_id' => $authority->id,
        'document_number' => '04',
        'issued_year' => 2024,
    ])->call('create')->assertHasFormErrors(['category_id']);

    $create->fillForm(['category_id' => $category->id])->call('create')->assertHasNoFormErrors();

    $law = LegalDocument::where('slug', 'example-law')->sole();
    expect($law->category->is($category))->toBeTrue();

    Livewire::test(EditLaw::class, ['record' => $law->id])
        ->callAction(TestAction::make('editOption')->schemaComponent('category_id'), [
            'name.en' => 'Updated category',
        ])->assertHasNoActionErrors();
    expect($category->refresh()->getTranslations('name'))->toBe(['ar' => 'تصنيف اختبار', 'en' => 'Updated category']);
    $first = $law->sections()->create(['number' => 1, 'title' => ['ar' => 'الفصل الأول'], 'sort_order' => 1]);
    $second = $law->sections()->create(['number' => 2, 'title' => ['ar' => 'الفصل الثاني'], 'sort_order' => 2]);

    app()->setLocale('ar');
    $this->get(LawResource::getUrl())->assertOk()->assertSeeText('قانون تجريبي');
    $this->get(LawResource::getUrl('view', ['record' => $law]))->assertOk();
    $this->get(LawResource::getUrl('edit', ['record' => $law]))->assertOk();
    $this->get(LawChapterResource::getUrl('create', ['document' => $law]))->assertOk();
    $this->get(LawChapterResource::getUrl('edit', ['document' => $law, 'record' => $first]))->assertOk();
    $this->get(LawChapterResource::getUrl('edit', ['document' => $law, 'record' => $foreignChapter]))->assertNotFound();
    $this->get(LawResource::getUrl('edit', ['record' => $constitution]))->assertNotFound();

    Livewire::test(LawChaptersRelationManager::class, ['ownerRecord' => $law, 'pageClass' => EditLaw::class])
        ->assertCanSeeTableRecords([$first, $second], inOrder: true)
        ->assertCanNotSeeTableRecords([$foreignChapter])
        ->call('toggleTableReordering')
        ->call('reorderTable', [$second->id, $first->id])
        ->assertHasNoErrors();

    expect($law->sections()->pluck('id')->all())->toBe([$second->id, $first->id]);
});
