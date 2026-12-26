<?php

use App\Filament\Resources\ElectronicServiceRequests\ElectronicServiceRequestResource;
use App\Filament\Resources\ElectronicServices\ElectronicServiceResource;
use Filament\Facades\Filament;

it('embeds the legal consultation chat on both services landing pages', function (): void {
    $this->get('/en')->assertOk()->assertSee('href="'.url('/en/services').'"', false);

    foreach ([
        ['', 'ar', 'طلب استشارة قانونية'],
        ['/en', 'en', 'Request a legal consultation'],
    ] as [$prefix, $locale, $title]) {
        $chatUrl = config('services.tawk.chat_urls.'.$locale);

        $this->get($prefix.'/services')->assertOk()
            ->assertSeeText($title)
            ->assertSee('<iframe src="'.$chatUrl.'"', false)
            ->assertDontSee('href="'.url($prefix.'/services/directory').'"', false);

        foreach (['directory', 'legal-consultation', 'requests/follow-up', 'draft-law-review/request'] as $path) {
            $this->get($prefix.'/services/'.$path)->assertNotFound();
        }
    }
});

it('removes the previous electronic service resources from the panel', function (): void {
    $resources = Filament::getPanel('admin')->getResources();

    expect($resources)
        ->not->toContain(ElectronicServiceResource::class)
        ->not->toContain(ElectronicServiceRequestResource::class);
});
