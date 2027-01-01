<?php

use App\Enums\AdminNavigationGroup;
use App\Enums\LegalCatalog;
use App\Filament\Resources\Laws\LawResource;
use App\Filament\Resources\LegalSections\LegalSectionResource;
use App\Filament\Resources\LegislationCategories\LegislationCategoryResource;
use App\Filament\Resources\LegislationCategories\Pages\ManageLegislationCategories;
use App\Filament\Resources\LegislationDocumentTypes\LegislationDocumentTypeResource;
use App\Filament\Resources\LegislationDocumentTypes\Pages\ManageLegislationDocumentTypes;
use App\Filament\Resources\Organizations\OrganizationResource;
use App\Filament\Resources\Organizations\Pages\ManageOrganizations;
use App\Models\Admin;
use App\Models\LegalDocument;
use App\Models\LegislationCategory;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('manages the lookup in the legislation lookup group and protects linked documents', function (string $resource, string $page, string $permissionSubject, string $foreignKey, string $label, ?LegalCatalog $catalog): void {
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create([
        'name' => 'Lookup editor',
        'email' => 'lookup-editor@example.test',
        'password' => 'test-editor-password',
    ]);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));

    $this->actingAs($admin, Admin::GUARD)->get($resource::getUrl())->assertForbidden();
    $this->get('/admin/legislation-classifications')->assertForbidden();
    $admin->givePermissionTo(Permission::findOrCreate("ViewAny:{$permissionSubject}", Admin::GUARD));
    $this->get($resource::getUrl(parameters: $catalog ? ['tab' => $catalog->value] : []))->assertOk();
    Livewire::withQueryParams($catalog ? ['tab' => $catalog->value] : [])->test($page)->assertActionHidden('create');

    if ($resource === OrganizationResource::class) {
        $this->get('/admin/legislation-classifications')->assertForbidden();
    } else {
        $this->get('/admin/legislation-classifications')->assertRedirect($resource::getUrl());
    }

    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    app()->setLocale('ar');
    $this->get($resource::getUrl(parameters: $catalog ? ['tab' => $catalog->value] : []))->assertOk()->assertSeeText('تصنيفات التشريعات والجهات')->assertSeeText($label);
    expect(LegislationDocumentTypeResource::getNavigationLabel())->toBe('الأنواع')
        ->and(LegislationCategoryResource::getNavigationLabel())->toBe('التصنيفات');

    app()->setLocale('en');
    $this->get($resource::getUrl(parameters: $catalog ? ['tab' => $catalog->value] : []))->assertOk()->assertSeeText('Legislation Categories and Authorities');

    expect($resource::getCluster())->toBeNull()
        ->and($resource::getNavigationGroup())->toBe(AdminNavigationGroup::LegislationLookups)
        ->and(LawResource::getNavigationGroup())->toBe(AdminNavigationGroup::Legislation)
        ->and(LegalSectionResource::getNavigationGroup())->toBe(AdminNavigationGroup::Legislation);

    $table = Livewire::withQueryParams($catalog ? ['tab' => $catalog->value] : [])->test($page)
        ->callAction('create', ['name' => ['ar' => 'سجل تجريبي', 'en' => 'Sample record']])
        ->assertHasNoActionErrors();
    $record = $resource::getModel()::query()->sole();

    $table->assertCanSeeTableRecords([$record])
        ->call('setTranslatableColumnLocale', 'name', 'en')
        ->searchTable('Sample')
        ->assertCanSeeTableRecords([$record])
        ->searchTable('')
        ->mountAction(TestAction::make('view')->table($record))
        ->assertSee('Sample record')
        ->unmountAction()
        ->callAction(TestAction::make('edit')->table($record), ['name.en' => 'Updated record'])
        ->assertHasNoActionErrors();
    expect($record->refresh()->getTranslations('name'))->toBe(['ar' => 'سجل تجريبي', 'en' => 'Updated record']);

    $law = LegalDocument::create([
        'slug' => 'linked-example',
        'title' => ['ar' => 'قانون تجريبي'],
        'catalog' => $catalog,
        $foreignKey => $record->id,
    ]);
    $delete = TestAction::make('delete')->table($record);
    $table->assertActionHidden($delete);

    $law->delete();
    $table->callAction($delete)->assertHasNoActionErrors();
    expect($record->fresh())->toBeNull();
})->with([
    'law categories' => [LegislationCategoryResource::class, ManageLegislationCategories::class, 'LawCategory', 'category_id', 'القوانين النافذة', LegalCatalog::Laws],
    'issuing authorities' => [OrganizationResource::class, ManageOrganizations::class, 'Organization', 'issuing_organization_id', 'الجهات المصدرة', null],
    'regulation types' => [LegislationDocumentTypeResource::class, ManageLegislationDocumentTypes::class, 'RegulationType', 'document_type_id', 'اللوائح', LegalCatalog::Regulations],
    'agreement categories' => [LegislationCategoryResource::class, ManageLegislationCategories::class, 'AgreementCategory', 'category_id', 'الاتفاقيات', LegalCatalog::Agreements],
    'agreement types' => [LegislationDocumentTypeResource::class, ManageLegislationDocumentTypes::class, 'AgreementType', 'document_type_id', 'الاتفاقيات', LegalCatalog::Agreements],
    'treaty categories' => [LegislationCategoryResource::class, ManageLegislationCategories::class, 'TreatyCategory', 'category_id', 'المعاهدات', LegalCatalog::Treaties],
    'decision categories' => [LegislationCategoryResource::class, ManageLegislationCategories::class, 'DecisionCategory', 'category_id', 'قرارات خاصة باليمن', LegalCatalog::Decisions],
    'treaty types' => [LegislationDocumentTypeResource::class, ManageLegislationDocumentTypes::class, 'TreatyType', 'document_type_id', 'المعاهدات', LegalCatalog::Treaties],
]);

it('redirects existing classification list links to their matching tabs', function (): void {
    $this->get('/admin/law-categories')->assertRedirect('/admin/legislation-classifications/categories?tab=laws');
    $this->get('/admin/legislation-classifications/treaty-types')->assertRedirect('/admin/legislation-classifications/document-types?tab=treaties');
});

it('limits tab records and creation to the active authorized legislation catalog', function (): void {
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create([
        'name' => 'Law category editor',
        'email' => 'law-category-editor@example.test',
        'password' => 'test-category-editor-password',
    ]);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));

    foreach (['ViewAny:LawCategory', 'Create:LawCategory'] as $permission) {
        $admin->givePermissionTo(Permission::findOrCreate($permission, Admin::GUARD));
    }

    $law = LegislationCategory::create(['catalog' => LegalCatalog::Laws, 'name' => ['ar' => 'تصنيف قانون']]);
    $treaty = LegislationCategory::create(['catalog' => LegalCatalog::Treaties, 'name' => ['ar' => 'تصنيف معاهدة']]);
    $this->actingAs($admin, Admin::GUARD);

    $table = Livewire::test(ManageLegislationCategories::class)
        ->assertSet('activeTab', LegalCatalog::Laws->value)
        ->assertCanSeeTableRecords([$law])
        ->assertCanNotSeeTableRecords([$treaty])
        ->assertActionVisible('create')
        ->set('activeTab', LegalCatalog::Treaties->value)
        ->assertCanNotSeeTableRecords([$law, $treaty])
        ->assertActionHidden('create');

    expect(array_keys($table->instance()->getTabs()))->toBe(['laws']);
});
