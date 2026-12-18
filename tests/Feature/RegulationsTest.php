<?php

use App\Filament\Resources\Regulations\Pages\CreateRegulation;
use App\Filament\Resources\Regulations\Pages\EditRegulation;
use App\Filament\Resources\Regulations\RegulationResource;
use App\Filament\Resources\Regulations\Resources\RegulationChapters\RegulationChapterResource;
use App\Models\Admin;
use App\Models\LegalDocument;
use Database\Seeders\LawExampleSeeder;
use Database\Seeders\RegulationExampleSeeder;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

it('filters regulations, protects downloads and links published implemented laws', function (): void {
    $this->withoutVite()->seed([LawExampleSeeder::class, RegulationExampleSeeder::class]);
    Storage::fake('local');
    $regulation = LegalDocument::where('slug', 'government-services-procedures-example')->sole();
    $law = $regulation->implementedLaw;
    $regulation->update(['pdf_path' => 'regulations/procedures.pdf']);
    Storage::disk('local')->put('regulations/procedures.pdf', '%PDF-1.4');

    $this->get('/legislation/regulations')->assertOk()->assertSeeText('لائحة إجراءات الخدمات الحكومية')
        ->assertSeeText('لائحة أعمال الإدارات الحكومية')->assertDontSeeText('قانون تنظيم الخدمات الحكومية');
    $this->get('/en/legislation/regulations?'.http_build_query([
        'q' => 'procedures',
        'category' => $regulation->regulation_type_id,
        'year' => $regulation->issued_year,
        'authority' => $regulation->issuing_organization_id,
    ]))->assertOk()->assertSeeText('Government Services Procedures Regulation')->assertDontSeeText('Government Departments Regulation');
    $this->get('/en/legislation/regulations/government-services-procedures-example')->assertOk()
        ->assertSeeText('Government Services Regulation Law')->assertSee('/en/legislation/laws/government-services-example')
        ->assertSeeText('Chapter One — Regulation details')->assertSeeText('The approved procedures');
    $this->get('/en/legislation/regulations/government-services-procedures-example/pdf')
        ->assertDownload('government-services-procedures-example.pdf');
    $this->get('/legislation/laws/government-services-procedures-example')->assertNotFound();
    $this->get('/legislation/regulations/government-services-example')->assertNotFound();

    $law->update(['is_active' => false]);
    $this->get('/en/legislation/regulations/government-services-procedures-example')->assertOk()
        ->assertDontSeeText('Government Services Regulation Law');

    $regulation->update(['is_active' => false]);
    $this->get('/legislation/regulations/government-services-procedures-example')->assertNotFound();
    $this->get('/legislation/regulations/government-services-procedures-example/pdf')->assertNotFound();
});

it('manages regulations and checks that the linked document belongs to the laws catalog', function (): void {
    $this->seed([LawExampleSeeder::class, RegulationExampleSeeder::class]);
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Regulation editor', 'email' => 'regulations@example.test', 'password' => 'test-editor-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD)->get('/admin/regulations')->assertForbidden();
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));

    $example = LegalDocument::where('slug', 'government-services-procedures-example')->sole();
    $create = Livewire::test(CreateRegulation::class)->fillForm([
        'title' => ['ar' => 'لائحة تجريبية', 'en' => 'Example regulation'],
        'slug' => 'test-regulation',
        'regulation_type_id' => $example->regulation_type_id,
        'issuing_organization_id' => $example->issuing_organization_id,
        'document_number' => '21',
        'issued_year' => 2025,
        'implemented_law_id' => $example->id,
    ])->call('create')->assertHasFormErrors(['implemented_law_id']);

    $create->fillForm(['implemented_law_id' => $example->implemented_law_id])->call('create')->assertHasNoFormErrors();
    $regulation = LegalDocument::where('slug', 'test-regulation')->sole();
    expect($regulation->implementedLaw->is($example->implementedLaw))->toBeTrue();

    Livewire::test(EditRegulation::class, ['record' => $regulation->getKey()])
        ->fillForm(['implemented_law_id' => null])
        ->call('save')->assertHasNoFormErrors();
    expect($regulation->refresh()->implemented_law_id)->toBeNull();

    $this->get(RegulationResource::getUrl('view', ['record' => $regulation]))->assertOk();
    $this->get(RegulationResource::getUrl('edit', ['record' => $example->implemented_law_id]))->assertNotFound();
    $this->get(RegulationChapterResource::getUrl('create', ['document' => $regulation]))->assertOk();
    $chapter = $example->sections()->sole();
    $this->get(RegulationChapterResource::getUrl('edit', ['document' => $example, 'record' => $chapter]))->assertOk();
    $this->get(RegulationChapterResource::getUrl('edit', ['document' => $regulation, 'record' => $chapter]))->assertNotFound();
});
