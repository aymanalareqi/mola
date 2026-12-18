<?php

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\AgreementCategories\AgreementCategoryResource;
use App\Filament\Resources\AgreementCategories\Pages\ManageAgreementCategories;
use App\Filament\Resources\AgreementTypes\AgreementTypeResource;
use App\Filament\Resources\AgreementTypes\Pages\ManageAgreementTypes;
use App\Filament\Resources\LawCategories\LawCategoryResource;
use App\Filament\Resources\LawCategories\Pages\ManageLawCategories;
use App\Filament\Resources\Laws\LawResource;
use App\Filament\Resources\LegalSections\LegalSectionResource;
use App\Filament\Resources\Organizations\OrganizationResource;
use App\Filament\Resources\Organizations\Pages\ManageOrganizations;
use App\Filament\Resources\RegulationTypes\Pages\ManageRegulationTypes;
use App\Filament\Resources\RegulationTypes\RegulationTypeResource;
use App\Models\Admin;
use App\Models\LegalDocument;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('manages the lookup in the legislation group and protects linked laws', function (string $resource, string $page, string $permissionSubject, string $foreignKey, string $label): void {
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create([
        'name' => 'Lookup editor',
        'email' => 'lookup-editor@example.test',
        'password' => 'test-editor-password',
    ]);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));

    $this->actingAs($admin, Admin::GUARD)->get($resource::getUrl())->assertForbidden();
    $admin->givePermissionTo(Permission::findOrCreate("ViewAny:{$permissionSubject}", Admin::GUARD));
    $this->get($resource::getUrl())->assertOk();
    Livewire::test($page)->assertActionHidden('create');

    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    app()->setLocale('ar');
    $this->get($resource::getUrl())->assertOk()->assertSeeText('التشريعات')->assertSeeText($label);
    app()->setLocale('en');
    $this->get($resource::getUrl())->assertOk()->assertSeeText('Legislation');

    expect($resource::getNavigationGroup())->toBe(AdminNavigationGroup::Legislation)
        ->and(LawResource::getNavigationGroup())->toBe(AdminNavigationGroup::Legislation)
        ->and(LegalSectionResource::getNavigationGroup())->toBe(AdminNavigationGroup::Legislation);

    $table = Livewire::test($page)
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
        $foreignKey => $record->id,
    ]);
    $delete = TestAction::make('delete')->table($record);
    $table->assertActionHidden($delete);

    $law->delete();
    $table->callAction($delete)->assertHasNoActionErrors();
    expect($record->fresh())->toBeNull();
})->with([
    'law categories' => [LawCategoryResource::class, ManageLawCategories::class, 'LawCategory', 'law_category_id', 'تصنيفات القوانين'],
    'issuing authorities' => [OrganizationResource::class, ManageOrganizations::class, 'Organization', 'issuing_organization_id', 'الجهات المصدرة'],
    'regulation types' => [RegulationTypeResource::class, ManageRegulationTypes::class, 'RegulationType', 'regulation_type_id', 'أنواع اللوائح'],
    'agreement categories' => [AgreementCategoryResource::class, ManageAgreementCategories::class, 'AgreementCategory', 'agreement_category_id', 'تصنيفات الاتفاقيات'],
    'agreement types' => [AgreementTypeResource::class, ManageAgreementTypes::class, 'AgreementType', 'agreement_type_id', 'أنواع الاتفاقيات'],
]);
