@use(App\Support\PublicUrl)
@use(Mcamara\LaravelLocalization\Facades\LaravelLocalization)

@props(['siteName'])

@php
    $isArabic = app()->getLocale() === 'ar';
    $homeUrl = route('home', ['locale' => $isArabic ? null : app()->getLocale()]);
    $onHome = request()->routeIs('home');
    $sectionRoutes = [
        'website.navigation.ministry' => 'ministry',
        'website.navigation.legislation' => 'legislation',
        'website.navigation.publications' => 'publications',
        'website.navigation.legal_library' => 'legal-library',
        'website.navigation.official_gazette' => 'gazette',
        'website.navigation.media_center' => 'news',
        'website.navigation.contact_support' => 'contact',
    ];
    $sectionIndexRoutes = ['legislation' => 'legislation.laws.index'];
    $sections = [
        'website.navigation.ministry',
        'website.navigation.legislation',
        'website.navigation.publications',
        'website.navigation.official_gazette',
        'website.navigation.legal_library',
        'website.navigation.media_center',
        'website.navigation.electronic_services',
        'website.navigation.contact_support',
    ];
@endphp

<header class="relative z-10">
    <div class="site-container flex min-h-(--site-header-height) items-center justify-between gap-3 sm:gap-4">
        <a href="{{ $homeUrl }}" class="min-w-0 rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-gold">
            <img src="{{ asset('images/mola/logo-light.svg') }}" alt="{{ $siteName }}" class="h-9 w-auto object-contain object-left min-[380px]:h-11 sm:h-13 rtl:object-right">
        </a>

        <nav aria-label="{{ __('website.navigation.main') }}" class="hidden min-[1440px]:block">
            <ul class="flex items-center gap-3.5 whitespace-nowrap text-base rtl:text-lg">
                <li>
                    <a href="{{ $homeUrl }}" @if ($onHome) aria-current="page" @endif @class(['relative py-3 focus-visible:outline-2 focus-visible:outline-site-gold', 'font-bold after:absolute after:start-1/2 after:top-full after:h-3 after:w-0.5 after:rounded-full after:bg-site-red' => $onHome])>
                        {{ __('website.navigation.home') }}
                    </a>
                </li>
                @foreach ($sections as $section)
                    @if (isset($sectionRoutes[$section]))
                        @php($active = request()->routeIs($sectionRoutes[$section].'.*') || ($section === 'website.navigation.media_center' && request()->routeIs('events.*', 'photos.*', 'videos.*', 'press-releases.*')))
                        <li>
                            <a href="{{ PublicUrl::route($sectionIndexRoutes[$sectionRoutes[$section]] ?? $sectionRoutes[$section].'.index') }}" @if ($active) aria-current="page" @endif @class(['relative py-3 focus-visible:outline-2 focus-visible:outline-site-gold', 'font-bold after:absolute after:start-1/2 after:top-full after:h-3 after:w-0.5 after:rounded-full after:bg-site-red' => $active])>{{ __($section) }}</a>
                        </li>
                    @else
                        <li>{{ __($section) }}</li>
                    @endif
                @endforeach
            </ul>
        </nav>

        <div class="flex shrink-0 items-center gap-1.25">
            <a href="{{ PublicUrl::route('search.index') }}" aria-label="{{ __('website.news.search_button') }}"
                class="grid size-10 place-items-center rounded-full hover:bg-site-night/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
                <img src="{{ asset('images/mola/site/search/header-magnifier.svg') }}" alt="">
            </a>

            <a href="{{ LaravelLocalization::getLocalizedURL($isArabic ? 'en' : false, request()->fullUrl(), [], true) }}"
                hreflang="{{ $isArabic ? 'en' : 'ar' }}"
                lang="{{ $isArabic ? 'en' : 'ar' }}"
                aria-label="{{ $isArabic ? 'English' : 'العربية' }}"
                class="inline-flex min-h-10 items-center gap-2 rounded-full bg-site-ink px-3.5 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-gold">
                <img src="{{ asset('images/mola/site/globe.svg') }}" alt="" width="19" height="19">
                {{ $isArabic ? 'EN' : 'عربي' }}
            </a>

            <details class="min-[1440px]:hidden">
                <summary class="grid size-10 cursor-pointer list-none place-items-center rounded-full border border-site-border text-site-ink focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red [&::-webkit-details-marker]:hidden">
                    <span class="sr-only">{{ __('website.navigation.main') }}</span>
                    <span aria-hidden="true" class="grid gap-1.25">
                        <span class="block h-px w-4 bg-current"></span>
                        <span class="block h-px w-4 bg-current"></span>
                        <span class="block h-px w-4 bg-current"></span>
                    </span>
                </summary>
                <nav aria-label="{{ __('website.navigation.main') }}" class="absolute inset-x-4 top-full z-10 rounded-xl border border-site-border bg-white p-4 shadow-xl sm:inset-x-8">
                    <ul class="grid gap-1 sm:grid-cols-2">
                        <li><a href="{{ $homeUrl }}" @if ($onHome) aria-current="page" @endif @class(['block rounded-md px-3 py-2 focus-visible:outline-2 focus-visible:outline-site-red', 'bg-site-red/10 font-semibold text-site-red' => $onHome])>{{ __('website.navigation.home') }}</a></li>
                        @foreach ($sections as $section)
                            @if (isset($sectionRoutes[$section]))
                                @php($active = request()->routeIs($sectionRoutes[$section].'.*') || ($section === 'website.navigation.media_center' && request()->routeIs('events.*', 'photos.*', 'videos.*', 'press-releases.*')))
                                <li><a href="{{ PublicUrl::route($sectionIndexRoutes[$sectionRoutes[$section]] ?? $sectionRoutes[$section].'.index') }}" @if ($active) aria-current="page" @endif @class(['block rounded-md px-3 py-2 focus-visible:outline-2 focus-visible:outline-site-red', 'bg-site-red/10 font-semibold text-site-red' => $active])>{{ __($section) }}</a></li>
                            @else
                                <li class="px-3 py-2 text-site-muted">{{ __($section) }}</li>
                            @endif
                        @endforeach
                    </ul>
                </nav>
            </details>
        </div>
    </div>
</header>
