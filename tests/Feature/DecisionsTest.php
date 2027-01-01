<?php

use App\Enums\LegalCatalog;
use App\Filament\Resources\Decisions\Pages\CreateDecision;
use App\Filament\Resources\Decisions\Pages\EditDecision;
use App\Models\Admin;
use App\Models\LegalDocument;
use App\Models\LegislationCategory;
use App\Models\Organization;
use Database\Seeders\DecisionCategorySeeder;
use Database\Seeders\DecisionExampleSeeder;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

it('creates and publishes Yemen decisions with translated content and protected downloads', function (): void {
    $this->withoutVite()->seed(DecisionCategorySeeder::class);
    Storage::fake('local');
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Editor', 'email' => 'editor@example.test', 'password' => 'test-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD)->get('/admin/decisions')->assertForbidden();
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $authority = Organization::create(['name' => ['ar' => 'جهة اختبار', 'en' => 'Test authority']]);
    $category = LegislationCategory::where('catalog', 'decisions')->firstOrFail();
    $other = LegislationCategory::create(['catalog' => 'laws', 'name' => ['ar' => 'تصنيف قانون']]);
    Livewire::test(CreateDecision::class)->fillForm([
        'title' => ['ar' => 'قرار تجريبي', 'en' => 'Test decision'],
        'decision_text' => ['ar' => 'نص تجريبي', 'en' => 'Unique provision'],
        'document_number' => 'A/42',
        'issued_on' => '2025-05-01',
        'category_id' => $other->id,
        'issuing_organization_id' => $authority->id,
        'source_url' => 'javascript:alert(1)',
        'slug' => 'test-decision',
    ])->call('create')->assertHasFormErrors(['category_id', 'source_url'])
        ->fillForm(['category_id' => $category->id, 'source_url' => 'https://example.org/decision'])
        ->call('create')->assertHasNoFormErrors();
    $decision = LegalDocument::sole();
    expect($decision->catalog)->toBe(LegalCatalog::Decisions)->and($decision->issued_year)->toBe(2025);
    $url = '/legislation/decisions/test-decision';
    $this->get($url)->assertNotFound();
    $this->get('/legislation/decisions')->assertOk()->assertDontSeeText('قرار تجريبي');
    foreach (['ar', 'en'] as $locale) {
        app()->setLocale($locale);
        foreach (['', '/create', '/'.$decision->id, '/'.$decision->id.'/edit'] as $path) {
            $this->get('/admin/decisions'.$path)->assertOk();
        }
    }
    Livewire::test(EditDecision::class, ['record' => $decision->id])
        ->fillForm(['published' => true, 'issued_on' => '2026-01-02', 'decision_text.ar' => 'النص المعدل'])
        ->call('save')->assertHasNoFormErrors();
    $decision->refresh();
    expect($decision->issued_year)->toBe(2026);
    $decision->update(['pdf_path' => 'decisions/test.pdf']);
    Storage::disk('local')->put('decisions/test.pdf', '%PDF-1.4');
    $this->get($url)->assertOk()->assertSeeText('النص المعدل')->assertSee('https://example.org/decision');
    $this->get('/en'.$url)->assertOk()->assertSeeText('Unique provision')->assertSeeText('2026-01-02');
    $this->get('/en/legislation/decisions?q=Unique&year=2026&category='.$category->id.'&authority='.$authority->id)
        ->assertOk()->assertSeeText('Test decision');
    $this->get('/en/search?q=Unique&scope=legislation')->assertOk()->assertSeeText('Test decision');
    $this->get('/legislation/decisions?year=2025')->assertDontSeeText('قرار تجريبي');
    $this->get('/legislation/laws/test-decision')->assertNotFound();
    $this->get($url.'/pdf')->assertDownload('test-decision.pdf');
    $decision->update(['published' => false]);
    $this->get($url.'/pdf')->assertNotFound();
});

it('seeds the three UN decisions without model events and preserves editorial changes', function (): void {
    $disk = Storage::fake('local');
    $this->withoutVite();
    LegalDocument::withoutEvents(fn () => $this->seed(DecisionExampleSeeder::class));
    $rows = LegalDocument::inCatalog(LegalCatalog::Decisions)->get();
    expect($rows)->toHaveCount(3);
    foreach ($rows as $row) {
        expect($row->issued_year)->toBe($row->issued_on->year)
            ->and($disk->get($row->pdf_path))->toStartWith('%PDF-');
        $this->get('/legislation/decisions/'.$row->slug)->assertOk()->assertSeeText('موجز غير رسمي')->assertSee($row->source_url);
        $this->get('/en/legislation/decisions/'.$row->slug)->assertOk()->assertSeeText('Unofficial summary');
        $this->get('/legislation/decisions/'.$row->slug.'/pdf')->assertDownload($row->slug.'.pdf');
    }
    $first = $rows->first();
    $first->update(['published' => false, 'title' => ['ar' => 'عنوان معدل'], 'pdf_path' => null]);
    $this->seed(DecisionExampleSeeder::class);
    expect(LegalDocument::count())->toBe(3)->and($first->refresh()->published)->toBeFalse()
        ->and($first->getTranslation('title', 'ar'))->toBe('عنوان معدل')->and($first->pdf_path)->toBeNull();
});
