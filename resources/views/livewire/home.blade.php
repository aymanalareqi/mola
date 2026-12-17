<section class="site-container flex flex-1 flex-col justify-center py-10 sm:py-14 lg:max-w-310 lg:py-13" aria-labelledby="hero-title">
    <div @class(['grid w-full items-center gap-y-8', 'lg:grid-cols-2 lg:gap-x-16 xl:gap-x-28' => $imageUrl])>
        <div @class(['mx-auto text-center' => ! $imageUrl]) aria-live="polite" aria-atomic="true">
            <div wire:key="hero-copy-{{ $slide?->id ?? 'intro' }}">
                <h1 id="hero-title" class="max-w-145 text-4xl leading-tight font-bold text-pretty break-words sm:text-5xl lg:text-[3.625rem] rtl:leading-[1.45]">
                    {{ $slide?->title ?: __('website.home.intro_title') }}
                </h1>
                <p @class(['mt-5 max-w-125 text-base leading-relaxed text-site-muted sm:text-xl rtl:leading-[1.65]', 'mx-auto' => ! $imageUrl])>
                    {{ $slide?->summary ?: __('website.home.intro_summary') }}
                </p>

                @if ($actionUrl && $slide?->action_label)
                    <a href="{{ $actionUrl }}" class="mt-7 inline-flex min-h-12 items-center justify-center gap-2.5 rounded-xl bg-site-red px-7 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red">
                        {{ $slide->action_label }}
                        <img src="{{ asset('images/mola/site/external-link.svg') }}" alt="" width="24" height="24">
                    </a>
                @endif
            </div>
        </div>

        @if ($imageUrl)
            <div class="mx-auto w-full max-w-[455px] lg:mx-0 lg:justify-self-end">
                <div class="site-hero-photo relative isolate mb-3" wire:key="hero-photo-{{ $slide?->id }}">
                    <div class="site-hero-photo-crop">
                        <img src="{{ $imageUrl }}" alt="" fetchpriority="high" width="1116" height="1410">
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if ($slideCount > 1)
        <div class="mt-5 flex w-full flex-wrap items-center justify-between gap-4 lg:grid lg:grid-cols-2 lg:gap-x-16 xl:gap-x-28">
            <div class="flex flex-wrap items-center gap-1" aria-label="{{ __('website.home.select_slide') }}" role="group">
                @for ($index = 0; $index < $slideCount; $index++)
                    <button type="button" wire:click="selectSlide({{ $index }})" aria-label="{{ __('website.home.go_to_slide', ['number' => $index + 1]) }}" @if ($index === $activeIndex) aria-current="true" @endif class="grid h-11 min-w-7 cursor-pointer place-items-center rounded-full focus-visible:outline-2 focus-visible:outline-site-red">
                        <span @class(['h-1.5 rounded-full', 'w-7 bg-site-red' => $index === $activeIndex, 'w-2.5 bg-site-muted/40' => $index !== $activeIndex])></span>
                    </button>
                @endfor
            </div>

            <div class="flex justify-center gap-2.5 lg:w-full lg:max-w-[455px] lg:justify-self-end">
                <button type="button" wire:click="moveSlide(-1)" aria-label="{{ __('website.home.previous_slide') }}" class="grid size-11 cursor-pointer place-items-center rounded-full border border-site-border hover:bg-site-red/10 focus-visible:outline-2 focus-visible:outline-site-red">
                    <span aria-hidden="true" class="site-hero-chevron ltr:rotate-180"></span>
                </button>
                <button type="button" wire:click="moveSlide(1)" aria-label="{{ __('website.home.next_slide') }}" class="grid size-11 cursor-pointer place-items-center rounded-full border border-site-border hover:bg-site-red/10 focus-visible:outline-2 focus-visible:outline-site-red">
                    <span aria-hidden="true" class="site-hero-chevron rtl:rotate-180"></span>
                </button>
            </div>
        </div>
    @endif
</section>
