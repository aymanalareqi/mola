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
