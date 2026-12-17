<?php

use App\Models\HomeSlide;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function (): void {
    $this->withoutVite();
});

it('renders the public layout in Arabic and English', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('lang="ar" dir="rtl"', false)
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

it('keeps the public locale on Livewire updates and only shows active slides in order', function (): void {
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

    $page = $this->get('/en')
        ->assertOk()
        ->assertSeeText('First public slide')
        ->assertSee(Storage::url('home-slides/example.webp'))
        ->assertSee('aria-label="Select a slide"', false)
        ->assertSee('aria-label="Next slide"', false)
        ->assertDontSeeText('Second public slide')
        ->assertDontSeeText('Unpublished slide');

    preg_match('/wire:snapshot="([^"]+)"/', (string) $page->getContent(), $matches);
    app()->setLocale('ar');

    $this->postJson(Livewire::getUpdateUri(), [
        'components' => [[
            'snapshot' => html_entity_decode($matches[1], ENT_QUOTES),
            'updates' => [],
            'calls' => [['path' => '', 'method' => 'moveSlide', 'params' => [1]]],
        ]],
    ], ['X-Livewire' => 'true'])
        ->assertOk()
        ->assertJsonPath('components.0.effects.html', fn (string $html): bool => str_contains($html, 'Second public slide')
            && ! str_contains($html, 'Unpublished slide')
            && str_contains($html, 'aria-label="Go to slide 2"'));
});
