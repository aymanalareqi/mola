<?php

use App\Enums\PublicationType;
use App\Models\GazetteIssue;
use App\Models\LegalDocument;
use App\Models\LibraryCategory;
use App\Models\LibraryItem;
use App\Models\Publication;

it('searches the four public legal sections and opens results in the selected language', function (): void {
    $this->withoutVite();
    LegalDocument::create(['slug' => LegalDocument::CONSTITUTION, 'title' => ['ar' => 'دستور العدالة'], 'is_active' => true]);
    $issue = [
        'slug' => 'justice-issue',
        'issue_number' => '724',
        'title' => ['ar' => 'عدد العدالة'],
        'description' => ['ar' => 'تفاصيل العدد الرسمي'],
        'published_on' => today(),
        'is_active' => true,
    ];
    GazetteIssue::create($issue);
    GazetteIssue::create([...$issue, 'slug' => 'future-issue', 'title' => ['ar' => 'العدالة عدد مستقبلي'], 'published_on' => today()->addDay()]);
    Publication::create([
        'type' => PublicationType::Guides,
        'slug' => 'justice-guide',
        'title' => ['ar' => 'دليل العدالة'],
        'published_at' => now(),
    ]);
    Publication::create([
        'type' => PublicationType::Guides,
        'slug' => 'unrelated-guide',
        'title' => ['en' => 'Unrelated guide'],
        'published_at' => now(),
    ]);
    Publication::create(['type' => PublicationType::Research, 'slug' => 'draft', 'title' => ['ar' => 'العدالة مسودة']]);
    $category = LibraryCategory::create(['key' => 'books', 'name' => ['ar' => 'كتب']]);
    LibraryItem::create([
        'library_category_id' => $category->id,
        'slug' => 'justice-library',
        'title' => ['ar' => 'مرجع العدالة', 'en' => 'Reference on justice'],
        'author_name' => ['ar' => 'العدالة'],
        'published_at' => now(),
    ]);

    $this->get('/en')->assertOk()
        ->assertSee('action="'.url('/en/search').'"', escape: false)
        ->assertSee('href="'.url('/en/search').'" aria-label="Search"', escape: false)
        ->assertSee('images/mola/site/search/header-magnifier.svg');
    $this->get('/en/search?'.http_build_query(['q' => 'العدالة']))
        ->assertOk()
        ->assertSeeText('دستور العدالة')
        ->assertSeeText('عدد العدالة')
        ->assertSeeText('تفاصيل العدد الرسمي')
        ->assertSeeText('4 results for “العدالة”')
        ->assertDontSee('images/mola/site/search/more.svg')
        ->assertDontSee('id="public-search-query"', false)
        ->assertSeeText('دليل العدالة')
        ->assertSeeText('Reference on justice')
        ->assertDontSeeText('العدالة مسودة')
        ->assertDontSeeText('العدالة عدد مستقبلي')
        ->assertSee(url('/en/legislation/constitution'))
        ->assertSee(url('/en/gazette?issue=justice-issue'))
        ->assertSee(url('/en/publications/guides?item=justice-guide'))
        ->assertSee(url('/en/legal-library?item=justice-library'));

    $this->get('/search?'.http_build_query(['q' => 'العدالة', 'scope' => 'library']))
        ->assertOk()->assertSeeText('مرجع العدالة')->assertDontSeeText('دليل العدالة');
    $this->get('/search?'.http_build_query(['q' => '٧٢٤', 'scope' => 'gazette']))
        ->assertOk()->assertSeeText('عدد العدالة')
        ->assertSeeText('نتيجة واحدة للبحث عن «٧٢٤»')
        ->assertSee('value="gazette" checked', false);
    $this->get('/en/publications/guides?item=justice-guide')
        ->assertOk()->assertSeeText('دليل العدالة')->assertDontSeeText('Unrelated guide');
    $this->get('/en/search?q=%25')->assertOk()->assertSeeText('No results match your search.');
    $this->get('/en/search?q[]=value&scope[]=gazette')->assertOk()->assertSeeText('Enter a keyword or number to search.');
});

it('keeps the selected scope and term on subsequent result pages', function (): void {
    $this->withoutVite();

    foreach (range(1, 13) as $number) {
        GazetteIssue::create([
            'slug' => 'test-issue-'.$number,
            'issue_number' => (string) $number,
            'title' => ['en' => 'Access issue '.$number],
            'published_on' => today(),
            'is_active' => true,
        ]);
    }

    $this->get('/en/search?q=Access&scope=gazette')
        ->assertOk()->assertSee('q=Access&amp;scope=gazette&amp;page=2', escape: false)
        ->assertSeeText('Access issue 13')->assertDontSee('/en/gazette/test-issue-1"');
    $this->get('/en/search?q=Access&scope=gazette&page=2')
        ->assertOk()->assertSeeText('Access issue 1')->assertDontSeeText('Access issue 13');
});
