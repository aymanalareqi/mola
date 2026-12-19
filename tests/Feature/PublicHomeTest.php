<?php

use App\Models\HomeSlide;
use App\Models\Publication;
use App\Support\SiteSettings;
use Database\Seeders\HomeQuickLinkSeeder;
use Database\Seeders\HomeSlideSeeder;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function (): void {
    $this->withoutVite();
});

it('renders the public layout in Arabic and English', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('lang="ar" dir="rtl"', false)
        ->assertDontSee('data-homepage-carousel', false)
        ->assertSee('hreflang="en" href="'.url('/en').'"', false)
        ->assertSee(Livewire::getUpdateUri(), false)
        ->assertSeeText('نحو بيئة قانونية أكثر وضوحًا ووصولٍ أسهل');

    $this->get('/en?source=home')
        ->assertOk()
        ->assertSee('lang="en" dir="ltr"', false)
        ->assertSee('href="'.url('/').'/?source=home"', false)
        ->assertSeeText('Toward a clearer, more accessible legal environment');
});

it('redirects the Arabic language prefix to the canonical homepage and rejects unsupported locales', function (): void {
    $this->get('/ar?source=home')
        ->assertStatus(301)
        ->assertRedirect(url('/').'/?source=home');

    $this->get('/fr')->assertNotFound();
});

it('links the seeded hero and quick-access cards to their public destinations in both languages', function (): void {
    Storage::fake();
    $this->seed([HomeSlideSeeder::class, HomeQuickLinkSeeder::class]);

    foreach (['', '/en'] as $prefix) {
        $response = $this->get($prefix === '' ? '/' : $prefix)->assertOk();
        $document = new DOMDocument;
        $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($document);

        expect($xpath->query('//section[@data-homepage-carousel]//a')->item(0)?->getAttribute('href'))
            ->toBe(url($prefix.'/legislation/constitution'));

        $quickLinks = iterator_to_array($xpath->query('//section[@aria-labelledby="quick-links-title"]//a'));
        expect(array_map(fn (DOMElement $link): string => $link->getAttribute('href'), $quickLinks))
            ->toBe(array_map(fn (string $destination): string => url($prefix.$destination), ['/services', '/legislation/laws', '/gazette', '/legal-library']));
    }
});

it('shows published homepage selections, configured indicators, and localized awareness messages', function (): void {
    $this->get('/en')->assertOk()->assertDontSee('home-indicators-title', false)
        ->assertSeeText('How do you find legislation?')
        ->assertSee('href="'.url('/en/legislation/laws').'"', false);

    $publications = collect([
        ['chosen-guide', 'Selected guide', now()->subDays(2)],
        ['new-research', 'Recent research', now()->subDay()],
        ['second-guide', 'Another selected publication', now()->subDays(3)],
        ['future-report', 'Scheduled report', now()->addDay()],
    ])->map(fn (array $record) => Publication::create([
        'type' => 'guides', 'slug' => $record[0], 'title' => ['ar' => $record[1]], 'published_at' => $record[2],
    ]));

    $this->get('/en')->assertOk()->assertSeeTextInOrder(['Recent research', 'Selected guide', 'Another selected publication'])
        ->assertDontSeeText('Scheduled report');

    SiteSettings::save('homepage', [
        'homepage_publications' => [$publications[2]->id, $publications[3]->id, $publications[0]->id],
        'homepage_indicators' => [['label' => ['ar' => 'أقسام الموقع'], 'icon' => 'sections', 'value' => 9]],
        'homepage_awareness' => [[
            'title' => ['ar' => 'كيف أجد العدد؟', 'en' => 'Finding an issue'],
            'description' => ['ar' => 'استخدم بيانات النشر.', 'en' => 'Use the publication details.'],
            'target_url' => '/gazette?year=2025',
        ]],
    ]);

    $this->get('/en')->assertOk()
        ->assertSeeTextInOrder(['Another selected publication', 'Selected guide', 'Ministry indicators', 'أقسام الموقع', 'Finding an issue'])
        ->assertSee('href="'.url('/en/publications/guides').'?item=chosen-guide"', false)
        ->assertSee('href="'.url('/en/gazette').'?year=2025"', false)
        ->assertDontSeeText('Recent research')
        ->assertDontSeeText('Scheduled report');
    $this->get('/')->assertOk()->assertSeeText('كيف أجد العدد؟')->assertDontSeeText('Finding an issue');
});

it('renders all published slides in order on the initial response', function (): void {
    foreach ([
        ['ar' => 'المسودة', 'en' => 'Unpublished slide', 'order' => 0, 'active' => false],
        ['ar' => 'الثاني', 'en' => 'Second public slide', 'order' => 2, 'active' => true],
        ['ar' => 'الأول', 'en' => 'First public slide', 'order' => 1, 'active' => true],
    ] as $entry) {
        HomeSlide::query()->create([
            'title' => ['ar' => $entry['ar'], 'en' => $entry['en']],
            'image_path' => 'home-slides/example.webp',
            'sort_order' => $entry['order'],
            'is_active' => $entry['active'],
        ]);
    }

    $this->get('/en')
        ->assertOk()
        ->assertSeeTextInOrder(['First public slide', 'Second public slide'])
        ->assertSee(Storage::url('home-slides/example.webp'))
        ->assertSee('data-homepage-carousel', false)
        ->assertSee('aria-label="Select a slide"', false)
        ->assertSee('data-slide-label="Go to slide :number"', false)
        ->assertSee('aria-label="Next slide"', false)
        ->assertDontSee('Pause slideshow')
        ->assertDontSeeText('Unpublished slide');

    $this->get('/')
        ->assertOk()
        ->assertSeeTextInOrder(['الأول', 'الثاني'])
        ->assertSee('data-slide-label="الانتقال إلى السلايد :number"', false)
        ->assertDontSeeText('المسودة');
});
