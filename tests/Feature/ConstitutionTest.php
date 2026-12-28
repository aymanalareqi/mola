<?php

use App\Filament\Resources\LegalDocuments\LegalDocumentResource;
use App\Filament\Resources\LegalDocuments\Pages\CreateLegalDocument;
use App\Filament\Resources\LegalSections\LegalSectionResource;
use App\Filament\Resources\LegalSections\Pages\CreateLegalSection;
use App\Filament\Resources\LegalSections\Pages\EditLegalSection;
use App\Filament\Resources\LegalSections\Pages\ListLegalSections;
use App\Filament\Resources\LegalSections\RelationManagers\ArticlesRelationManager;
use App\Filament\Resources\LegalSections\Resources\LegalArticles\LegalArticleResource;
use App\Filament\Resources\LegalSections\Resources\LegalArticles\Pages\CreateLegalArticle;
use App\Filament\Resources\LegalSections\Resources\LegalArticles\Pages\EditLegalArticle;
use App\Models\Admin;
use App\Models\LegalDocument;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('reads published chapters and searches by localized text and Arabic digits', function (): void {
    $this->withoutVite();
    Storage::fake('local');

    $document = LegalDocument::create([
        'slug' => LegalDocument::CONSTITUTION,
        'title' => ['ar' => 'الدستور', 'en' => 'The Constitution'],
        'published' => true,
    ]);

    $first = $document->sections()->create(['number' => 1, 'title' => ['ar' => 'المبادئ العامة', 'en' => 'Principles'], 'sort_order' => 1]);
    $second = $document->sections()->create(['number' => 2, 'title' => ['ar' => 'أسس المجتمع', 'en' => 'Society'], 'sort_order' => 2]);
    $first->articles()->create(['number' => 1, 'body' => ['ar' => 'نص اختباري أول', 'en' => 'First example text']]);
    $second->articles()->create(['number' => 12, 'body' => ['ar' => 'عبارة عن المجتمع', 'en' => 'Example text about society']]);
    $second->articles()->create(['number' => 15, 'body' => ['ar' => 'النفاذ إلى العدالة']]);

    $this->get('/legislation/constitution')->assertOk()
        ->assertSeeText('نص اختباري أول')->assertDontSeeText('عبارة عن المجتمع');
    $this->get('/en/legislation/constitution?chapter='.$second->id)->assertOk()
        ->assertSeeText('Example text about society')->assertDontSeeText('First example text')
        ->assertSeeText('النفاذ إلى العدالة');
    $this->get('/legislation/constitution?q='.rawurlencode('١٢'))->assertOk()
        ->assertSeeText('عبارة عن المجتمع')->assertDontSeeText('النفاذ إلى العدالة');
    $this->get('/en/legislation/constitution?q=about%20society')->assertOk()
        ->assertSeeText('Example text about society')->assertDontSeeText('First example text');
    $this->get('/en/legislation/constitution?q='.rawurlencode('العدالة'))->assertOk()->assertSeeText('النفاذ إلى العدالة');

    Storage::disk('local')->put('legal-documents/constitution.pdf', '%PDF-1.4');
    $document->update(['pdf_path' => 'legal-documents/constitution.pdf']);
    $this->get('/en/legislation/constitution/pdf')->assertDownload('constitution.pdf');
    $document->update(['published' => false]);
    $this->get('/legislation/constitution')->assertNotFound();
    $this->get('/legislation/constitution/pdf')->assertNotFound();
});

it('searches visible article text and copies numbered clauses without markup', function (): void {
    $this->withoutVite();
    $document = LegalDocument::create([
        'slug' => LegalDocument::CONSTITUTION, 'title' => ['ar' => 'الدستور'], 'published' => true,
    ]);
    $chapter = $document->sections()->create(['number' => 1, 'title' => ['ar' => 'الباب الأول']]);
    $article = $chapter->articles()->create(['number' => 7, 'body' => [
        'ar' => '<p>أحكام <strong>المادة</strong></p><ol start="3"><li><p>البند الأول</p><ul><li>تفصيل</li></ul></li><li>البند الثاني</li></ol>',
        'en' => '<p onclick="badClick()">Rights <em>and</em> duties<br>Law &amp; justice<script>badScript()</script></p>',
    ]]);
    $chapter->articles()->create(['number' => 8, 'body' => ['ar' => "متن قديم\n<em>نص حرفي</em>"]]);

    $this->get('/legislation/constitution?q='.rawurlencode('أحكام المادة'))->assertOk()
        ->assertSee('<strong>المادة</strong>', false)->assertSee('<ol start="3">', false)
        ->assertSee("data-copy=\"أحكام المادة\n3. البند الأول\n• تفصيل\n4. البند الثاني\"", false)
        ->assertDontSeeText('متن قديم');
    $this->get('/en/legislation/constitution?q=Rights%20and%20duties')->assertOk()
        ->assertSee('<em>and</em>', false)->assertSee("data-copy=\"Rights and duties\nLaw &amp; justice\"", false)
        ->assertDontSee('badClick')->assertDontSee('badScript');
    $this->get('/legislation/constitution?q=strong')->assertDontSee('id="article-'.$article->id.'"', false);
    $this->get('/en/legislation/constitution?q='.rawurlencode('متن قديم'))->assertOk()
        ->assertSee('<em>نص حرفي</em>')->assertSee("متن قديم\n<em>نص حرفي</em>");

    $article->setTranslation('body', 'en', null)->save();
    $this->get('/en/legislation/constitution?q='.rawurlencode('أحكام المادة'))->assertOk()
        ->assertSee('<strong>المادة</strong>', false)->assertSee('3. البند الأول');
    $this->get('/en/legislation/constitution?q=Rights')->assertDontSee('id="article-'.$article->id.'"', false);
});

it('manages chapters and saves articles through standalone pages scoped to their chapter', function (): void {
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Constitution editor', 'email' => 'constitution@example.test', 'password' => 'test-editor-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD)->get('/admin/legal-documents')->assertForbidden();
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));

    Livewire::test(ListLegalSections::class)
        ->assertActionHidden('create')
        ->assertActionHasUrl('constitutionSettings', LegalDocumentResource::getUrl('create'));

    Livewire::test(CreateLegalDocument::class)->fillForm([
        'title' => ['ar' => 'الدستور', 'en' => 'The Constitution'],
    ])->call('create')->assertHasNoFormErrors();

    $document = LegalDocument::sole();
    $settingsView = LegalDocumentResource::getUrl('view', ['record' => $document]);
    $settingsEdit = LegalDocumentResource::getUrl('edit', ['record' => $document]);
    $this->get($settingsView)->assertOk()->assertSeeText(__('No PDF attached'));
    $this->get($settingsEdit)->assertOk()->assertSeeText(__('Publication'))->assertSeeText(__('PDF file'));
    $document->update(['pdf_path' => 'legal-documents/constitution-sample.pdf']);
    $this->get($settingsView)->assertOk()->assertSeeText('constitution-sample.pdf');

    $otherSection = $document->sections()->create([
        'number' => 2, 'title' => ['ar' => 'المجتمع', 'en' => 'Society'], 'sort_order' => 1,
    ]);
    Livewire::test(CreateLegalSection::class)
        ->fillForm(['number' => 2, 'title' => ['ar' => 'المبادئ', 'en' => 'Principles']])
        ->call('create')
        ->assertHasFormErrors(['number' => 'unique'])
        ->fillForm(['number' => 1])
        ->call('create')
        ->assertHasNoFormErrors();

    $section = $document->sections()->where('number', 1)->sole();
    expect($section->sort_order)->toBe(2);
    $existing = $section->articles()->create(['number' => 1, 'body' => ['ar' => 'مادة محفوظة', 'en' => 'Existing article']]);
    $otherDocument = LegalDocument::create(['slug' => 'other-document', 'title' => ['ar' => 'وثيقة أخرى']]);
    $foreign = $otherDocument->sections()->create(['number' => 1, 'title' => ['ar' => 'باب آخر']]);

    app()->setLocale('ar');
    $this->get('/admin/legal-documents')->assertOk()->assertSeeText('أبواب الدستور')->assertSeeText('إعدادات الدستور');
    app()->setLocale('en');
    $this->get('/admin/legal-documents')->assertOk()->assertSeeText('Constitution Chapters')->assertSeeText('Constitution settings');

    Livewire::test(ListLegalSections::class)
        ->assertActionHasUrl('constitutionSettings', LegalDocumentResource::getUrl('edit', ['record' => $document]))
        ->assertCanSeeTableRecords([$otherSection, $section], inOrder: true)
        ->assertCanNotSeeTableRecords([$foreign])
        ->call('setTranslatableColumnLocale', 'title', 'en')
        ->searchTable('Principles')
        ->assertCanSeeTableRecords([$section])
        ->assertCanNotSeeTableRecords([$otherSection])
        ->searchTable('')
        ->call('toggleTableReordering')
        ->call('reorderTable', [$section->getKey(), $otherSection->getKey()])
        ->assertHasNoErrors();

    expect($document->sections()->pluck('id')->all())->toBe([$section->id, $otherSection->id]);

    $this->get(LegalSectionResource::getUrl('edit', ['record' => $foreign]))->assertNotFound();
    $editUrl = LegalSectionResource::getUrl('edit', ['record' => $section]);
    $this->get($editUrl)->assertOk();

    $createArticleUrl = LegalArticleResource::getUrl('create', ['section' => $section]);
    Livewire::test(ArticlesRelationManager::class, ['ownerRecord' => $section, 'pageClass' => EditLegalSection::class])
        ->assertCanSeeTableRecords([$existing])->assertSee($createArticleUrl);

    $submitArticle = function (string $url, string $method, array $updates) {
        $response = $this->get($url)->assertOk()->assertSeeText(__('Back to chapter'));
        preg_match_all('/wire:snapshot="([^"]+)"/', $response->getContent(), $matches);

        $component = $method === 'create' ? CreateLegalArticle::class : EditLegalArticle::class;
        $snapshot = collect($matches[1])->map(fn (string $value): string => html_entity_decode($value))
            ->first(fn (string $value): bool => json_decode($value, true, flags: JSON_THROW_ON_ERROR)['memo']['name'] === $component);
        expect($snapshot)->toBeString();

        return $this->postJson(route('default-livewire.update'), [
            'components' => [[
                'snapshot' => $snapshot,
                'updates' => $updates,
                'calls' => [['path' => '', 'method' => $method, 'params' => []]],
            ]],
        ], ['X-Livewire' => ''])->assertOk();
    };

    $submitArticle($createArticleUrl, 'create', ['data.number' => $existing->number, 'data.body.ar' => 'رقم مكرر'])
        ->assertJsonMissingPath('components.0.effects.redirect');
    expect($section->articles()->count())->toBe(1);

    $submitArticle($createArticleUrl, 'create', ['data.number' => 2, 'data.body.ar' => '<p><br></p>'])
        ->assertJsonMissingPath('components.0.effects.redirect');
    expect($section->articles()->count())->toBe(1);

    $submitArticle($createArticleUrl, 'create', [
        'data.number' => 2, 'data.title.ar' => 'مادة جديدة', 'data.body.ar' => '<p>مادة <strong>تجريبية</strong></p>', 'data.body.en' => 'Example article',
    ])->assertJsonStructure(['components' => [['effects' => ['redirect']]]]);

    $article = $section->articles()->where('number', 2)->sole();
    $viewArticleUrl = LegalArticleResource::getUrl('view', ['section' => $section, 'record' => $article]);
    $editArticleUrl = LegalArticleResource::getUrl('edit', ['section' => $section, 'record' => $article]);
    $this->get($viewArticleUrl)->assertOk()->assertSee('<strong>تجريبية</strong>', false)
        ->assertSee(LegalSectionResource::getUrl('view', ['record' => $section, 'relation' => 'articles']));
    $this->get(LegalArticleResource::getUrl('edit', ['section' => $otherSection, 'record' => $article]))->assertNotFound();
    $submitArticle($editArticleUrl, 'save', ['data.body.en' => '<p>Updated <em>example</em> article</p>'])
        ->assertJsonMissingPath('components.0.effects.redirect');

    expect($article->refresh()->getTranslations('body'))
        ->toBe(['ar' => '<p>مادة <strong>تجريبية</strong></p>', 'en' => '<p>Updated <em>example</em> article</p>'])
        ->and($article->getTranslations('body_text'))
        ->toBe(['ar' => 'مادة تجريبية', 'en' => 'Updated example article']);

    Livewire::test(ArticlesRelationManager::class, ['ownerRecord' => $section, 'pageClass' => EditLegalSection::class])
        ->call('setTranslatableColumnLocale', 'body_text', 'en')
        ->searchTable('Updated example')->assertCanSeeTableRecords([$article])->assertCanNotSeeTableRecords([$existing])
        ->assertSeeText('Updated example article')->searchTable('strong')->assertCanNotSeeTableRecords([$article]);

    $admin->removeRole(Admin::SUPER_ADMIN_ROLE);
    $admin->givePermissionTo(
        Permission::findOrCreate('ViewAny:LegalDocument', Admin::GUARD),
        Permission::findOrCreate('View:LegalDocument', Admin::GUARD),
    );
    $this->get('/admin/legal-documents')->assertOk();
    $this->get($editUrl)->assertForbidden();
    $this->get($createArticleUrl)->assertForbidden();
    $this->get($editArticleUrl)->assertForbidden();
    $this->get($viewArticleUrl)->assertOk();
    $this->get(LegalSectionResource::getUrl('view', ['record' => $section]))->assertOk();

    $admin->givePermissionTo(Permission::findOrCreate('Update:LegalDocument', Admin::GUARD));
    $this->get($editUrl)->assertOk();
});
