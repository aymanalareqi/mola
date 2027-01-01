<?php

use App\Filament\Resources\Agreements\AgreementResource;
use App\Filament\Resources\Organizations\OrganizationResource;
use App\Filament\Resources\Treaties\Pages\CreateTreaty;
use App\Filament\Resources\Treaties\Resources\TreatyChapters\TreatyChapterResource;
use App\Filament\Resources\Treaties\TreatyResource;
use App\Models\Admin;
use App\Models\LegalDocument;
use App\Models\LegislationCategory;
use App\Models\Organization;
use Database\Seeders\AgreementExampleSeeder;
use Database\Seeders\TreatyExampleSeeder;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

it('keeps treaties separate from agreements and serves localized details and published PDFs', function (): void {
    $this->withoutVite()->seed([AgreementExampleSeeder::class, TreatyExampleSeeder::class]);
    Storage::fake('local');
    $slug = 'regional-legal-cooperation-example';
    $treaty = LegalDocument::where('slug', $slug)->sole();
    $treaty->update(['pdf_path' => 'treaties/example.pdf']);
    Storage::disk('local')->put('treaties/example.pdf', '%PDF-1.4');

    $this->get('/en/legislation/agreements')->assertOk()
        ->assertSee('aria-controls="agreement-categories" aria-expanded="true"', false)
        ->assertSee('aria-controls="treaty-categories" aria-expanded="false"', false);

    $this->get('/legislation/treaties')->assertOk()
        ->assertSee('aria-controls="agreement-categories" aria-expanded="false"', false)
        ->assertSee('aria-controls="treaty-categories" aria-expanded="true"', false)
        ->assertSeeText('معاهدات دولية')->assertSeeText('معاهدات إقليمية')->assertSeeText('معاهدات ثنائية')
        ->assertSeeText('قرارات اليمن للآليات الدولية')->assertSeeText('معاهدة التعاون القانوني الإقليمي');

    $regional = LegislationCategory::where('catalog', 'treaties')->where('name->en', 'Regional treaties')->sole();
    $this->get('/en/legislation/treaties?'.http_build_query([
        'q' => 'Legal cooperation', 'type' => $treaty->document_type_id, 'year' => 2024,
        'authority' => $treaty->issuing_organization_id, 'category' => $regional->id,
    ]))->assertOk()->assertSeeText('Regional Legal Cooperation Treaty')->assertDontSeeText('Bilateral Judicial Cooperation Treaty');
    $this->get('/en/legislation/treaties/'.$slug)->assertOk()->assertSeeText('Treaty details')
        ->assertSeeText('Sample partner organization')->assertSeeText('Pending ratification')->assertSeeText('Scope of cooperation');
    $this->get('/en/legislation/treaties/'.$slug.'/pdf')->assertDownload($slug.'.pdf');
    $this->get('/legislation/agreements/'.$slug)->assertNotFound();
    $this->get('/legislation/treaties/legal-administrative-cooperation-example')->assertNotFound();

    $treaty->update(['published' => false]);
    $this->get('/legislation/treaties/'.$slug)->assertNotFound();
    $this->get('/legislation/treaties/'.$slug.'/pdf')->assertNotFound();
});

it('manages treaty metadata and preserves party associations in the treaty catalog', function (): void {
    $this->seed(TreatyExampleSeeder::class);
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Treaty editor', 'email' => 'treaty-editor@example.test', 'password' => 'test-editor-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD)->get('/admin/treaties')->assertForbidden();
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $example = LegalDocument::where('slug', 'regional-legal-cooperation-example')->sole();
    $party = Organization::where('name->en', 'Sample partner organization')->sole();

    Livewire::test(CreateTreaty::class)->fillForm([
        'title' => ['ar' => 'معاهدة تجريبية', 'en' => 'Example treaty'],
        'slug' => 'test-treaty',
        'category_id' => $example->category_id,
        'document_type_id' => $example->document_type_id,
        'agreementParties' => [$party->id],
        'signed_year' => 2025,
        'subject' => ['ar' => 'موضوع تجريبي', 'en' => 'Sample subject'],
        'ratification_status' => 'pending',
    ])->call('create')->assertHasNoFormErrors();

    $treaty = LegalDocument::where('slug', 'test-treaty')->sole();
    expect($treaty->agreementParties->modelKeys())->toBe([$party->id])
        ->and($party->treaties()->whereKey($treaty->id)->exists())->toBeTrue()
        ->and($party->agreements()->exists())->toBeFalse()
        ->and(OrganizationResource::canDelete($party))->toBeFalse();

    $this->get(TreatyResource::getUrl('view', ['record' => $treaty]))->assertOk()->assertSeeText('Sample subject');
    $this->get(AgreementResource::getUrl('edit', ['record' => $treaty]))->assertNotFound();
    $this->get(TreatyChapterResource::getUrl('edit', ['document' => $example, 'record' => $example->sections()->sole()]))->assertOk();
});
