<?php

use App\Enums\RatificationStatus;
use App\Filament\Resources\Agreements\AgreementResource;
use App\Filament\Resources\Agreements\Pages\CreateAgreement;
use App\Filament\Resources\Agreements\Pages\EditAgreement;
use App\Filament\Resources\Agreements\Resources\AgreementChapters\AgreementChapterResource;
use App\Filament\Resources\Organizations\OrganizationResource;
use App\Models\Admin;
use App\Models\LegalDocument;
use App\Models\LegislationCategory;
use Database\Seeders\AgreementExampleSeeder;
use Database\Seeders\LawExampleSeeder;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

it('publishes an independent localized agreement catalog with its categories, parties and protected PDF', function (): void {
    $this->withoutVite()->seed([LawExampleSeeder::class, AgreementExampleSeeder::class]);
    Storage::fake('local');
    $slug = 'legal-administrative-cooperation-example';
    $agreement = LegalDocument::where('slug', $slug)->sole();
    $agreement->update(['pdf_path' => 'agreements/example.pdf']);
    Storage::disk('local')->put('agreements/example.pdf', '%PDF-1.4');

    $this->get('/legislation/agreements')->assertOk()
        ->assertSeeText('اتفاقيات دولية')->assertSeeText('اتفاقيات إقليمية')->assertSeeText('اتفاقيات ثنائية')
        ->assertSeeText('قرارات اليمن للآليات الدولية')->assertSeeText('اتفاقية التعاون القانوني والإداري');

    $international = LegislationCategory::where('catalog', 'agreements')->where('name->en', 'International agreements')->sole();
    $this->get('/en/legislation/agreements?category='.$international->id)->assertOk()
        ->assertSeeText('Arbitration Cooperation Agreement')->assertDontSeeText('Legal and Administrative Cooperation Agreement');
    $this->get('/en/legislation/agreements?'.http_build_query([
        'q' => 'Legal cooperation', 'type' => $agreement->document_type_id, 'year' => 2024,
        'authority' => $agreement->issuing_organization_id, 'category' => $agreement->category_id,
    ]))->assertOk()->assertSeeText('Legal and Administrative Cooperation Agreement')->assertDontSeeText('Arbitration Cooperation Agreement');
    $this->get('/en/legislation/agreements/'.$slug)->assertOk()
        ->assertSeeText('Ministry of Education')->assertSeeText('Ministry of Economy')
        ->assertSeeText('Ratified')->assertSeeText('Scope of cooperation');
    $this->get('/en/legislation/agreements/'.$slug.'/pdf')->assertDownload($slug.'.pdf');
    $this->get('/legislation/laws/'.$slug)->assertNotFound();
    $this->get('/legislation/agreements/government-services-example')->assertNotFound();

    $agreement->update(['published' => false]);
    $this->get('/legislation/agreements/'.$slug)->assertNotFound();
    $this->get('/legislation/agreements/'.$slug.'/pdf')->assertNotFound();
});

it('saves translated agreement metadata and parties through Filament', function (): void {
    $this->seed(AgreementExampleSeeder::class);
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Agreement editor', 'email' => 'agreement-editor@example.test', 'password' => 'test-editor-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD)->get('/admin/agreements')->assertForbidden();
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));

    $example = LegalDocument::where('slug', 'legal-administrative-cooperation-example')->sole();
    $parties = $example->agreementParties;

    Livewire::test(CreateAgreement::class)->fillForm([
        'title' => ['ar' => 'اتفاقية تجريبية', 'en' => 'Example agreement'],
        'slug' => 'test-agreement',
        'category_id' => $example->category_id,
        'document_type_id' => $example->document_type_id,
        'agreementParties' => $parties->modelKeys(),
        'signed_year' => 2025,
        'subject' => ['ar' => 'موضوع تجريبي', 'en' => 'Sample subject'],
        'ratification_status' => RatificationStatus::Pending->value,
    ])->call('create')->assertHasNoFormErrors();

    $agreement = LegalDocument::where('slug', 'test-agreement')->sole();
    expect($agreement->agreementParties->modelKeys())->toEqualCanonicalizing($parties->modelKeys())
        ->and($agreement->ratification_status)->toBe(RatificationStatus::Pending);

    Livewire::test(EditAgreement::class, ['record' => $agreement->id])->fillForm([
        'agreementParties' => [$parties->first()->id],
        'subject.en' => 'Updated subject',
    ])->call('save')->assertHasNoFormErrors();

    expect($agreement->refresh()->getTranslations('subject'))->toBe(['ar' => 'موضوع تجريبي', 'en' => 'Updated subject'])
        ->and($agreement->agreementParties->modelKeys())->toBe([$parties->first()->id]);
    expect(OrganizationResource::canDelete($parties->first()))->toBeFalse();

    $this->get(AgreementResource::getUrl('view', ['record' => $agreement]))->assertOk()->assertSeeText('Updated subject');
    $this->get(AgreementChapterResource::getUrl('edit', ['document' => $example, 'record' => $example->sections()->sole()]))->assertOk();
});
