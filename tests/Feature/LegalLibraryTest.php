<?php

use App\Filament\Resources\LibraryCategories\LibraryCategoryResource;
use App\Filament\Resources\LibraryCategories\Pages\ManageLibraryCategories;
use App\Filament\Resources\LibraryItems\LibraryItemResource;
use App\Filament\Resources\LibraryItems\Pages\CreateLibraryItem;
use App\Filament\Resources\LibraryItems\Pages\EditLibraryItem;
use App\Models\Admin;
use App\Models\LibraryCategory;
use App\Models\LibraryItem;
use App\Models\Organization;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

it('finds published references by title, author and subject and combines library filters', function (): void {
    Storage::fake('local');
    $path = LibraryItem::FILE_DIRECTORY.'/drafting.pdf';
    Storage::disk('local')->put($path, '%PDF-1.7');
    Storage::disk('local')->put('publications/files/another.pdf', '%PDF-1.7');

    $books = LibraryCategory::create(['key' => 'legal-books', 'name' => ['ar' => 'كتب قانونية', 'en' => 'Legal books']]);
    $journals = LibraryCategory::create(['key' => 'journals', 'name' => ['ar' => 'دوريات']]);
    $authority = Organization::create(['name' => ['ar' => 'جهة نشر']]);
    $otherAuthority = Organization::create(['name' => ['ar' => 'جهة أخرى']]);
    $reference = [
        'library_category_id' => $books->id,
        'organization_id' => $authority->id,
        'slug' => 'drafting',
        'title' => ['ar' => 'دليل الصياغة', 'en' => 'Drafting guide'],
        'author_name' => ['ar' => 'مها أحمد'],
        'subject' => ['ar' => 'أصول التشريع', 'en' => 'Legislative procedure'],
        'publication_year' => 2025,
        'published_at' => now()->subDay(),
        'file_path' => $path,
    ];
    LibraryItem::create($reference);
    LibraryItem::create([...$reference, 'slug' => 'other-organization', 'title' => ['en' => 'Other organization'], 'organization_id' => $otherAuthority->id]);
    LibraryItem::create([...$reference, 'slug' => 'other-category', 'title' => ['en' => 'Other category'], 'library_category_id' => $journals->id]);
    LibraryItem::create([...$reference, 'slug' => 'other-year', 'title' => ['en' => 'Other year'], 'publication_year' => 2026]);
    LibraryItem::create([...$reference, 'slug' => 'draft', 'title' => ['ar' => 'مرجع مسودة'], 'published_at' => null]);
    LibraryItem::create([...$reference, 'slug' => 'scheduled', 'title' => ['ar' => 'مرجع مجدول'], 'published_at' => now()->addDay()]);
    LibraryItem::create([...$reference, 'slug' => 'wrong-folder', 'title' => ['ar' => 'ملف خارج المكتبة'], 'author_name' => null, 'subject' => null, 'file_path' => 'publications/files/another.pdf']);

    $this->get('/legal-library')
        ->assertOk()->assertSeeText('دليل الصياغة')->assertDontSeeText('مرجع مسودة')->assertDontSeeText('مرجع مجدول')
        ->assertSee('/legal-library/drafting/pdf')->assertDontSee('/legal-library/wrong-folder/pdf')
        ->assertSee('aria-haspopup="dialog"', false)->assertSeeText('لا يوجد ملف متاح للتحميل لهذا المرجع حاليًا.');

    foreach (['Drafting guide', 'مها أحمد', 'Legislative procedure'] as $term) {
        $query = http_build_query(['q' => $term, 'category' => 'legal-books', 'organization' => $authority->id, 'year' => 2025]);
        $this->get('/en/legal-library?'.$query)
            ->assertOk()
            ->assertSeeText('Drafting guide')
            ->assertDontSeeText('Other organization')
            ->assertDontSeeText('Other category')
            ->assertDontSeeText('Other year');
    }

    $this->get('/legal-library?q[]=ignore&category[]=ignore&year[]=2025&organization[]=1')->assertOk();
    $this->get('/legal-library?q=absent')->assertOk()->assertSeeText('لم نجد مراجع مطابقة للبحث والفلاتر المحددة.');
    $this->get('/en/legal-library/drafting/pdf')->assertOk()->assertDownload('drafting.pdf');
    $this->get('/legal-library/draft/pdf')->assertNotFound();
    $this->get('/legal-library/scheduled/pdf')->assertNotFound();
    $this->get('/legal-library/wrong-folder/pdf')->assertNotFound();
    Storage::disk('local')->delete($path);
    $this->get('/legal-library/drafting/pdf')->assertNotFound();
    $this->get('/en/legal-library?item=drafting')->assertOk()
        ->assertDontSee('/en/legal-library/drafting/pdf')
        ->assertSeeText('No download file is currently available for this reference.');
});

it('manages both library resources and protects classifications in use', function (): void {
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Library editor', 'email' => 'library-editor@example.test', 'password' => 'test-editor-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD);
    $this->get(LibraryCategoryResource::getUrl())->assertForbidden();
    $this->get(LibraryItemResource::getUrl())->assertForbidden();
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));

    $categories = Livewire::test(ManageLibraryCategories::class)
        ->callAction('create', ['key' => 'references', 'name' => ['ar' => 'المراجع', 'en' => 'References'], 'sort_order' => 1])
        ->assertHasNoActionErrors();

    $category = LibraryCategory::sole();
    $this->get(LibraryItemResource::getUrl('create'))->assertOk()->assertSeeText(__('Reference files'));
    Livewire::test(CreateLibraryItem::class)->fillForm([
        'slug' => 'sample-reference',
        'library_category_id' => $category->id,
        'title' => ['ar' => 'مرجع تجريبي', 'en' => 'Sample reference'],
        'subject' => ['ar' => 'القانون'],
        'publication_year' => 2025,
    ])->call('create')->assertHasNoErrors();

    $item = LibraryItem::sole();
    expect($item->published_at)->toBeNull();

    $viewUrl = LibraryItemResource::getUrl('view', ['record' => $item]);
    $editUrl = LibraryItemResource::getUrl('edit', ['record' => $item]);
    $this->get(LibraryItemResource::getUrl())->assertOk()->assertSee($viewUrl)->assertSee($editUrl);
    $this->get($viewUrl)->assertOk()->assertSee('مرجع تجريبي')->assertSeeText(__('No PDF attached'));
    $this->get($editUrl)->assertOk()->assertSeeText(__('Reference files'));
    Livewire::test(EditLibraryItem::class, ['record' => $item->getRouteKey()])
        ->fillForm(['title.en' => 'Updated reference'])
        ->call('save')
        ->assertHasNoErrors();

    expect($item->refresh()->getTranslations('title'))->toEqual(['ar' => 'مرجع تجريبي', 'en' => 'Updated reference']);
    $categories->assertActionHidden(TestAction::make('delete')->table($category));
});
