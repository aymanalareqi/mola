<section class="site-container flex flex-1 items-center py-12 sm:py-16 lg:py-11" aria-labelledby="hero-title">
    <div @class(['grid w-full items-center gap-y-10', 'lg:grid-cols-2 lg:gap-x-16 xl:gap-x-28' => $imageUrl])>
        <div @class(['lg:ps-8' => $imageUrl, 'mx-auto text-center' => ! $imageUrl])>
            <div wire:key="hero-copy-{{ $slide?->id ?? 'intro' }}" aria-live="polite">
                <h1 id="hero-title" class="max-w-145 text-4xl leading-tight font-bold text-balance sm:text-5xl lg:text-6xl rtl:leading-[1.4]">
                    {{ $slide?->title ?: __('website.home.intro_title') }}
                </h1>
                <p @class(['mt-5 max-w-125 text-base leading-relaxed text-site-on-dark sm:text-xl rtl:leading-[1.7]', 'mx-auto' => ! $imageUrl])>
                    {{ $slide?->summary ?: __('website.home.intro_summary') }}
                </p>

                @if ($actionUrl && $slide?->action_label)
                    <a href="{{ $actionUrl }}" class="mt-7 inline-flex min-h-12 items-center justify-center gap-2.5 rounded-xl bg-site-red px-7 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-gold">
                        {{ $slide->action_label }}
                        <img src="{{ asset('images/mola/site/external-link.svg') }}" alt="" width="24" height="24">
                    </a>
                @endif
            </div>

            @if ($slideCount > 1)
                <div class="mt-6 flex flex-wrap items-center gap-2" aria-label="{{ __('website.home.select_slide') }}" role="group">
                    @for ($index = 0; $index < $slideCount; $index++)
                        <button type="button" wire:click="selectSlide({{ $index }})" aria-label="{{ __('website.home.go_to_slide', ['number' => $index + 1]) }}" @if ($index === $activeIndex) aria-current="true" @endif class="grid h-9 min-w-7 cursor-pointer place-items-center rounded-full focus-visible:outline-2 focus-visible:outline-site-gold">
                            <span @class(['h-1.5 rounded-full', 'w-7 bg-site-gold' => $index === $activeIndex, 'w-2.5 bg-white/40' => $index !== $activeIndex])></span>
                        </button>
                    @endfor
                </div>
            @endif
        </div>

        @if ($imageUrl)
            <div class="mx-auto w-full max-w-110 sm:w-4/5 lg:w-full lg:justify-self-center">
                <div class="site-hero-photo relative isolate mb-1.5" wire:key="hero-photo-{{ $slide?->id }}">
                    <img src="{{ $imageUrl }}" alt="" fetchpriority="high" class="aspect-[1116/1410] w-full object-cover">
                </div>

                @if ($slideCount > 1)
                    <div class="mt-5 flex justify-center gap-2.5">
                        <button type="button" wire:click="moveSlide(-1)" aria-label="{{ __('website.home.previous_slide') }}" class="grid size-11 cursor-pointer place-items-center rounded-full border border-white/30 hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-site-gold">
                            <img src="{{ asset('images/mola/site/chevron.svg') }}" alt="" width="7" height="13" class="ltr:rotate-180">
                        </button>
                        <button type="button" wire:click="moveSlide(1)" aria-label="{{ __('website.home.next_slide') }}" class="grid size-11 cursor-pointer place-items-center rounded-full border border-white/30 hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-site-gold">
                            <img src="{{ asset('images/mola/site/chevron.svg') }}" alt="" width="7" height="13" class="rtl:rotate-180">
                        </button>
                    </div>
                @endif
            </div>
        @endif
    </div>
</section>
