@use(App\Enums\MinistryPage)
@use(App\Models\ElectronicService)
@use(App\Support\PublicUrl)
@use(Mcamara\LaravelLocalization\Facades\LaravelLocalization)

@props(['siteName'])

@php
    $isArabic = app()->getLocale() === 'ar';
    $homeUrl = route('home', ['locale' => $isArabic ? null : app()->getLocale()]);
    $currentRoute = str_replace('.localized.', '.', request()->route()?->getName() ?? '');
    $consultationService = ElectronicService::publishedConsultation();
    $onHome = $currentRoute === 'home';
    $sections = [
        'website.navigation.home' => ['route' => 'home'],
        'website.navigation.ministry' => [
            'route' => 'ministry.index',
            'children' => collect(MinistryPage::cases())->mapWithKeys(fn (MinistryPage $page) => [
                'ministry.'.$page->routeSuffix() => $page->navigationLabel(),
            ])->all(),
        ],
        'website.navigation.legislation' => [
            'route' => 'legislation.laws.index',
            'children' => [
                'legislation.index' => 'website.legislation.constitution',
                'legislation.laws.index' => 'website.legislation.laws',
                'legislation.regulations.index' => 'website.legislation.regulations',
                'legislation.agreements.index' => 'website.legislation.agreements',
                'legislation.treaties.index' => 'website.legislation.treaties',
            ],
        ],
        'website.navigation.publications' => [
            'route' => 'publications.index',
            'children' => [
                'publications.index' => 'website.publications.research',
                'publications.guides' => 'website.publications.guides',
            ],
        ],
        'website.navigation.official_gazette' => [
            'route' => 'gazette.about',
            'children' => [
                'gazette.about' => 'website.gazette.about',
                'gazette.index' => 'website.gazette.archive',
            ],
        ],
        'website.navigation.legal_library' => ['route' => 'legal-library.index'],
        'website.navigation.media_center' => [
            'route' => 'news.index',
            'children' => [
                'news.index' => 'website.news.title',
                'events.index' => 'website.events.title',
                'press-releases.index' => 'website.navigation.press_releases',
                'photos.index' => 'website.photos.title',
                'videos.index' => 'website.videos.title',
            ],
        ],
        'website.navigation.electronic_services' => [
            'route' => 'services.index',
            'children' => array_filter([
                'services.index' => 'website.services.directory',
                'services.consultation' => $consultationService?->title,
                'services.request-follow-up' => 'website.service_requests.follow_up',
            ]),
        ],
        'website.navigation.contact_support' => ['route' => 'contact.index'],
    ];
    $sectionActive = fn (string $route): bool => $currentRoute === $route
        || (str_ends_with($route, '.index') && str_starts_with($currentRoute, substr($route, 0, -5)));
@endphp

<header @class(['relative z-10', 'border-b border-[#f2f1ee] bg-white' => ! $onHome])>
    <div @class([
        'site-container flex min-h-(--site-header-height) items-center justify-between gap-2 sm:gap-3',
        'min-[1440px]:translate-y-6' => $onHome,
    ])>
        <a href="{{ $homeUrl }}" aria-label="{{ $siteName }}" class="min-w-0 rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-gold xl:shrink-0">
            <img src="{{ asset('images/mola/logo-light.svg') }}" alt="" width="390" height="87" class="h-9 w-auto object-contain object-left min-[380px]:h-11 sm:h-13 xl:h-[58px] xl:w-[260px] rtl:object-right">
        </a>

        <nav aria-label="{{ __('website.navigation.main') }}" class="hidden xl:block">
            <ul class="flex items-center gap-3 whitespace-nowrap text-base leading-[26px] text-site-night min-[1440px]:gap-4 rtl:min-[1440px]:text-lg ltr:text-sm">
                @foreach ($sections as $label => $section)
                    @php
                        $route = $section['route'] ?? null;
                        $children = $section['children'] ?? [];
                        $active = collect(array_keys($children))->contains($sectionActive) || ($route && $sectionActive($route));
                    @endphp

                    @if ($route)
                        <li class="relative"
                            @if ($children)
                                x-data="{ expanded: false, pinned: false }"
                                @pointerenter="if ($event.pointerType === 'mouse') expanded = true"
                                @pointerleave="if ($event.pointerType === 'mouse' && !pinned && !$el.querySelector(':focus-visible')) expanded = false"
                                @click.outside="expanded = pinned = false"
                                @focusout="if (!$el.contains($event.relatedTarget)) expanded = pinned = false"
                                @keydown.escape="if (expanded) { $event.stopPropagation(); expanded = pinned = false; $refs.toggle.focus() }"
                            @endif
                        >
                            <div @class([
                                'relative flex min-h-11 items-center',
                                'font-bold after:pointer-events-none after:absolute after:top-[calc(50%+19px)] after:left-1/2 after:h-[18px] after:w-1 after:-translate-x-1/2 after:rounded-full after:bg-site-red' => $active,
                            ])>
                                <a href="{{ $route === 'home' ? $homeUrl : PublicUrl::route($route) }}"
                                    @if ($currentRoute === $route) aria-current="page" @elseif ($active) aria-current="location" @endif
                                    class="flex min-h-11 items-center rounded-sm hover:text-site-red focus-visible:outline-2 focus-visible:outline-site-red">{{ __($label) }}</a>

                                @if ($children)
                                    <button type="button" x-ref="toggle" aria-expanded="false" x-bind:aria-expanded="expanded.toString()"
                                        aria-controls="site-menu-{{ $loop->iteration }}"
                                        aria-label="{{ __('website.navigation.submenu', ['section' => __($label)]) }}"
                                        @click="expanded = !pinned; pinned = expanded"
                                        class="sr-only cursor-pointer rounded-sm focus:not-sr-only focus:absolute focus:end-0 focus:top-full focus:z-30 focus:grid focus:size-9 focus:place-items-center focus:bg-white focus-visible:outline-2 focus-visible:outline-site-red">
                                        <img src="{{ asset('images/mola/site/header/chevron.svg') }}" alt="" x-bind:class="{ 'rotate-180': expanded }">
                                    </button>
                                @endif
                            </div>

                            @if ($children)
                                <div id="site-menu-{{ $loop->iteration }}" hidden x-bind:hidden="!expanded"
                                    class="absolute start-0 top-full z-20 w-max max-w-72 pt-2">
                                    <x-site.header-links :links="$children" :current-route="$currentRoute" />
                                </div>
                            @endif
                        </li>
                    @else
                        <li class="text-site-muted">{{ __($label) }}</li>
                    @endif
                @endforeach
            </ul>
        </nav>

        <div class="flex shrink-0 items-center gap-1 xl:gap-1.5">
            <a href="{{ PublicUrl::route('search.index') }}" aria-label="{{ __('website.news.search_button') }}"
                class="grid size-10 place-items-center rounded-full hover:bg-site-night/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
                <img src="{{ asset('images/mola/site/search/header-magnifier.svg') }}" alt="">
            </a>

            <a href="{{ LaravelLocalization::getLocalizedURL($isArabic ? 'en' : false, request()->fullUrl(), [], true) }}"
                hreflang="{{ $isArabic ? 'en' : 'ar' }}"
                lang="{{ $isArabic ? 'en' : 'ar' }}"
                aria-label="{{ $isArabic ? 'English' : 'العربية' }}"
                class="inline-flex min-h-[39px] items-center gap-2 rounded-full bg-site-ink px-3.5 text-[15px] font-semibold leading-5 text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-gold">
                <img src="{{ asset('images/mola/site/globe.svg') }}" alt="">
                {{ $isArabic ? 'EN' : 'عربي' }}
            </a>

            <details x-data @click.outside="$el.open = false"
                @keydown.escape="if ($el.open) { $el.open = false; $refs.mobileToggle.focus() }"
                class="xl:hidden">
                <summary x-ref="mobileToggle" class="grid size-10 cursor-pointer list-none place-items-center rounded-full border border-site-border text-site-ink focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red [&::-webkit-details-marker]:hidden">
                    <span class="sr-only">{{ __('website.navigation.main') }}</span>
                    <span aria-hidden="true" class="grid gap-1.25">
                        <span class="block h-px w-4 bg-current"></span>
                        <span class="block h-px w-4 bg-current"></span>
                        <span class="block h-px w-4 bg-current"></span>
                    </span>
                </summary>

                <nav aria-label="{{ __('website.navigation.main') }}" class="absolute inset-x-4 top-full z-10 max-h-[calc(100dvh-var(--site-header-height)-1rem)] overflow-y-auto overscroll-contain rounded-xl border border-site-border bg-white p-3 shadow-xl sm:inset-x-8">
                    <ul class="grid gap-1">
                        @foreach ($sections as $label => $section)
                            @php
                                $route = $section['route'] ?? null;
                                $children = $section['children'] ?? [];
                                $active = collect(array_keys($children))->contains($sectionActive) || ($route && $sectionActive($route));
                            @endphp

                            <li>
                                @if ($children)
                                    <details @if ($active) open @endif class="group"
                                        @keydown.escape="if ($el.open) { $event.stopPropagation(); $el.open = false; $el.querySelector('summary').focus() }">
                                        <summary @class([
                                            'flex min-h-11 cursor-pointer list-none items-center justify-between gap-2 rounded-md px-3 py-2 focus-visible:outline-2 focus-visible:outline-site-red [&::-webkit-details-marker]:hidden',
                                            'bg-site-red/10 font-semibold text-site-red' => $active,
                                        ])>
                                            {{ __($label) }}
                                            <img src="{{ asset('images/mola/site/header/chevron.svg') }}" alt="" class="shrink-0 group-open:rotate-180">
                                        </summary>
                                        <x-site.header-links :links="$children" :current-route="$currentRoute" :mobile="true" />
                                    </details>
                                @elseif ($route)
                                    <a href="{{ $route === 'home' ? $homeUrl : PublicUrl::route($route) }}"
                                        @if ($currentRoute === $route) aria-current="page" @endif
                                        @class([
                                            'flex min-h-11 items-center rounded-md px-3 py-2 focus-visible:outline-2 focus-visible:outline-site-red',
                                            'bg-site-red/10 font-semibold text-site-red' => $active,
                                        ])>{{ __($label) }}</a>
                                @else
                                    <span class="flex min-h-11 items-center px-3 py-2 text-site-muted">{{ __($label) }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </nav>
            </details>
        </div>
    </div>
</header>
