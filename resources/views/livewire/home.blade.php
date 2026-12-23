<div class="flex flex-1 flex-col">
    <div class="site-hero relative isolate flex flex-col">
        <div class="site-intro-background" aria-hidden="true"></div>

        @php($hasCarousel = count($slides) > 1)

        <section
            class="site-container flex flex-1 flex-col justify-center py-4 lg:max-w-310 lg:pt-[35px] lg:pb-[77px]"
            @if ($hasCarousel)
                data-homepage-carousel
                aria-label="{{ __('website.home.carousel') }}"
            @else
                aria-labelledby="hero-title"
            @endif
        >
            <div @if ($hasCarousel) class="swiper site-carousel-viewport w-full" data-carousel-viewport @endif>
                <div @if ($hasCarousel) class="swiper-wrapper" @endif>
                    @foreach ($slides ?: [null] as $slide)
                        @php($imageUrl = $slide['imageUrl'] ?? null)
                        @php($heading = $loop->first ? 'h1' : 'h2')

                        <div
                            @if ($hasCarousel) class="swiper-slide" @endif
                            @if (! $loop->first) inert aria-hidden="true" @endif
                        >
                            <div @class([
                                'flex h-full w-full flex-col items-center justify-center gap-y-5 lg:grid lg:gap-y-8',
                                'max-lg:min-h-[calc(var(--hero-height)-88px)]' => $imageUrl && $hasCarousel,
                                'max-lg:min-h-[calc(var(--hero-height)-32px)]' => $imageUrl && ! $hasCarousel,
                                'lg:grid-cols-2 lg:gap-x-16 xl:gap-x-28' => $imageUrl,
                            ])>
                                <div @class(['max-lg:w-full max-lg:shrink-0 max-lg:text-center', 'mx-auto text-center' => ! $imageUrl])>
                                    <{{ $heading }} @if ($loop->first) id="hero-title" @endif class="max-lg:mx-auto max-w-145 text-[clamp(1.875rem,4.5dvh,2.25rem)] leading-tight font-bold text-pretty break-words sm:text-[2.625rem] lg:text-5xl xl:text-[3.625rem] rtl:leading-[1.45] xl:rtl:leading-[98px] xl:rtl:-my-[7px]">
                                        {{ ($slide['title'] ?? null) ?: __('website.home.intro_title') }}
                                    </{{ $heading }}>
                                    <p @class(['mt-4 max-lg:mx-auto max-w-[499px] lg:mt-6 text-base leading-[1.45] font-medium text-site-muted sm:text-[21px] sm:leading-[30px]', 'mx-auto' => ! $imageUrl])>
                                        {{ ($slide['summary'] ?? null) ?: __('website.home.intro_summary') }}
                                    </p>

                                    @if (! empty($slide['actionUrl']) && ! empty($slide['actionLabel']))
                                        <a href="{{ $slide['actionUrl'] }}" class="mt-5 inline-flex min-h-12.5 lg:mt-8 items-center justify-center gap-2.5 rounded-xl bg-site-red px-7 font-semibold sm:min-w-[215px] sm:px-10 sm:text-lg text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red">
                                            {{ $slide['actionLabel'] }}
                                            <img src="{{ asset('images/mola/site/external-link.svg') }}" alt="" width="24" height="24">
                                        </a>
                                    @endif
                                </div>

                                @if ($imageUrl)
                                    <div class="mx-auto w-full max-w-(--hero-photo-width) max-lg:grid max-lg:min-h-36 max-lg:flex-1 max-lg:place-items-center max-lg:[container-type:size] lg:mx-0 lg:justify-self-end">
                                        <div class="site-hero-photo relative isolate">
                                            <div class="site-hero-photo-crop">
                                                <img src="{{ $imageUrl }}" alt="" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif width="1116" height="1410">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if ($hasCarousel)
                <div class="mt-4 flex w-full flex-wrap items-center justify-between gap-4 lg:mt-[29px] lg:grid lg:grid-cols-2 lg:gap-x-16 xl:gap-x-28">
                    <div
                        class="flex flex-wrap items-center gap-1"
                        data-carousel-pagination
                        data-slide-label="{{ __('website.home.go_to_slide') }}"
                        aria-label="{{ __('website.home.select_slide') }}"
                        role="group"
                    ></div>

                    <div class="flex justify-center gap-2.5 lg:w-full lg:max-w-(--hero-photo-width) lg:justify-self-end">
                        <button type="button" data-carousel-prev aria-label="{{ __('website.home.previous_slide') }}" class="grid size-10 cursor-pointer place-items-center rounded-full border border-site-border hover:bg-site-red/10 focus-visible:outline-2 focus-visible:outline-site-red">
                            <x-site.icon name="icons/chevron-left" class="h-[13.5px] w-[7.293px] text-site-red rtl:rotate-180" />
                        </button>
                        <button type="button" data-carousel-next aria-label="{{ __('website.home.next_slide') }}" class="grid size-10 cursor-pointer place-items-center rounded-full border border-site-border hover:bg-site-red/10 focus-visible:outline-2 focus-visible:outline-site-red">
                            <x-site.icon name="icons/chevron-left" class="h-[13.5px] w-[7.293px] text-site-red ltr:rotate-180" />
                        </button>
                    </div>
                </div>
            @endif
        </section>
    </div>

    @if ($quickLinks !== [])
        <x-site.quick-links :links="$quickLinks" />
    @endif

    @if ($news->isNotEmpty())
        <x-site.home-news :news="$news" />
    @endif

    <x-site.home-search />

    @if ($publications->isNotEmpty())
        <x-site.home-publications :publications="$publications" />
    @endif

    @if ($indicators !== [])
        <x-site.home-indicators :indicators="$indicators" />
    @endif

    @if ($awareness->isNotEmpty())
        <x-site.home-awareness :messages="$awareness" />
    @endif
</div>
