@use(App\Enums\MinistryPage)
@use(App\Models\ElectronicService)
@use(App\Support\PublicUrl)
@use(Mcamara\LaravelLocalization\Facades\LaravelLocalization)

@props(['siteName', 'searchTerm' => null, 'searchScope' => 'all'])

@php
    $isArabic = app()->getLocale() === 'ar';
    $homeUrl = route('home', ['locale' => $isArabic ? null : app()->getLocale()]);
    $currentRoute = str_replace('.localized.', '.', request()->route()?->getName() ?? '');
    $consultationService = ElectronicService::publishedConsultation();
    $onHome = $currentRoute === 'home';
    $hasSearchDialog = $onHome || $searchTerm !== null;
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
        'website.home.contact' => ['route' => 'contact.index'],
    ];
    $sectionActive = fn (string $route): bool => $currentRoute === $route
        || (str_ends_with($route, '.index') && str_starts_with($currentRoute, substr($route, 0, -5)));
@endphp

<header
    @class([
        'sticky top-0 z-10 motion-safe:transition-[background-color,box-shadow] motion-safe:duration-300',
        'bg-white shadow-[inset_0_-1px_0_#f2f1ee]' => ! $onHome,
    ])
    x-data="{ scrolled: window.scrollY > 16 }"
    @scroll.window.throttle.50ms="scrolled = window.scrollY > 16"
    :style="scrolled ? 'background-color: rgb(255 255 255 / 90%)' : ''"
    :class="{ 'shadow-sm backdrop-blur-lg': scrolled }"
>
    <div class="site-container flex min-h-(--site-header-height) items-center justify-between gap-2 sm:gap-3 xl:w-[min(100%-5rem,85rem)] xl:pb-1">
        <a href="{{ $homeUrl }}" aria-label="{{ $siteName }}" class="min-w-0 rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-gold xl:shrink-0">
            <img src="{{ asset('images/mola/logo-light.svg') }}" alt="" width="390" height="87" class="h-9 w-auto object-contain object-left min-[380px]:h-11 sm:h-13 xl:h-[51px] xl:w-[220px] ltr:xl:max-[1360px]:w-[180px] rtl:object-right">
        </a>

        <nav aria-label="{{ __('website.navigation.main') }}" class="hidden xl:block"
            x-data="{ menu: null, pinned: false, close() { this.menu = null; this.pinned = false } }"
            @click.outside="close()">
            <ul class="flex items-center gap-2 whitespace-nowrap text-sm leading-[26px] text-site-night ltr:text-[13px] ltr:max-[1400px]:gap-1 rtl:min-[1360px]:text-base rtl:min-[1440px]:text-lg">
                @foreach ($sections as $label => $section)
                    @php
                        $route = $section['route'] ?? null;
                        $children = $section['children'] ?? [];
                        $active = collect(array_keys($children))->contains($sectionActive) || ($route && $sectionActive($route));
                    @endphp

                    @if ($route)
                        <li class="relative"
                            @if ($children)
                                x-data="{ id: {{ $loop->iteration }}, get expanded() { return this.menu === this.id } }"
                                @pointerenter="if ($event.pointerType === 'mouse' && !expanded) { menu = id; pinned = false }"
                                @pointerleave="if (expanded && $event.pointerType === 'mouse' && !pinned && !$el.querySelector(':focus-visible')) close()"
                                @focusout="if (expanded && !$el.contains($event.relatedTarget)) close()"
                                @keydown.escape="if (expanded) { $event.stopPropagation(); close(); $refs.toggle.focus() }"
                            @endif
                        >
                            <div @class([
                                'relative flex min-h-11 items-center',
                                'font-bold after:pointer-events-none after:absolute after:top-[calc(50%+19px)] after:left-1/2 after:h-[18px] after:w-1 after:-translate-x-1/2 after:rounded-full after:bg-site-red' => $active,
                            ])>
                                <a href="{{ $route === 'home' ? $homeUrl : PublicUrl::route($route) }}"
                                    @if ($currentRoute === $route) aria-current="page" @elseif ($active) aria-current="location" @endif
                                    class="grid min-h-11 items-center rounded-sm hover:text-site-red focus-visible:outline-2 focus-visible:outline-site-red">
                                    <span class="col-start-1 row-start-1">{{ __($label) }}</span>
                                    {{-- Reserve the active label width so navigation stays aligned between pages. --}}
                                    <span aria-hidden="true" class="invisible col-start-1 row-start-1 font-bold">{{ __($label) }}</span>
                                </a>

                                @if ($children)
                                    <button type="button" x-ref="toggle" aria-expanded="false" x-bind:aria-expanded="expanded.toString()"
                                        aria-controls="site-menu-{{ $loop->iteration }}"
                                        aria-label="{{ __('website.navigation.submenu', ['section' => __($label)]) }}"
                                        @click="if (expanded && pinned) close(); else { menu = id; pinned = true }"
                                        class="grid h-11 w-5 shrink-0 cursor-pointer place-items-center rounded-sm focus-visible:outline-2 focus-visible:outline-site-red">
                                        <img src="{{ asset('images/mola/site/header/chevron.svg') }}" alt="" class="motion-safe:transition-transform motion-safe:duration-200" x-bind:class="{ 'rotate-180': expanded }">
                                    </button>
                                @endif
                            </div>

                            @if ($children)
                                <div id="site-menu-{{ $loop->iteration }}" x-show="expanded" style="display: none"
                                    x-bind:inert="!expanded"
                                    x-transition:enter="motion-safe:transition motion-safe:duration-150 motion-safe:ease-out"
                                    x-transition:leave="motion-safe:transition motion-safe:duration-100 motion-safe:ease-in"
                                    x-transition:enter-start="opacity-0 -translate-y-1"
                                    x-transition:leave-end="opacity-0 -translate-y-1"
                                    class="absolute start-0 top-full z-20 pt-9">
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

        <div class="flex shrink-0 items-center gap-1 xl:gap-1.5" x-data>
            <a href="{{ PublicUrl::route('search.index') }}" aria-label="{{ __('website.news.search_button') }}"
                @if ($hasSearchDialog) aria-haspopup="dialog" @click.prevent="$refs.homeSearch.showModal()" @endif
                class="grid size-10 place-items-center rounded-full hover:bg-site-night/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
                <img src="{{ asset('images/mola/site/search/header-magnifier.svg') }}" alt="">
            </a>

            @if ($hasSearchDialog)
                <dialog x-ref="homeSearch" aria-labelledby="home-search-dialog-title" @click.self="$el.close()"
                    @keydown.escape.prevent="$el.close()"
                    class="m-auto w-[min(600px,100%-2rem)] rounded-[14px] bg-white text-site-ink backdrop:bg-site-night/65 backdrop:backdrop-blur-sm">
                    <form action="{{ PublicUrl::route('search.index') }}" method="get" class="grid gap-4 p-6">
                        <div class="flex items-center justify-between">
                            <label id="home-search-dialog-title" for="home-search-input" class="text-xl leading-[30px] font-semibold">{{ __('website.home.search_title') }}</label>
                            <button type="button" @click="$refs.homeSearch.close()" class="cursor-pointer" aria-label="{{ __('website.home.close') }}">
                                <x-site.icon name="icons/close" class="size-6 text-site-night" />
                            </button>
                        </div>
                        <div class="flex gap-2.5">
                            <input id="home-search-input" name="q" value="{{ $searchTerm }}" type="search" required autofocus maxlength="100"
                                placeholder="{{ __('website.laws.search') }}" class="min-w-0 flex-1 rounded-[10px] border border-site-border px-4 focus:outline-site-red">
                            <button class="min-h-12.5 cursor-pointer rounded-[10px] bg-site-red px-4 font-semibold text-white hover:bg-site-red-hover sm:w-28">{{ __('website.news.search_button') }}</button>
                        </div>
                        @if ($searchTerm !== null)
                            <x-site.search-scopes :scope="$searchScope" />
                        @endif
                    </form>
                </dialog>
            @endif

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
