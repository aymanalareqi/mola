@use(Mcamara\LaravelLocalization\Facades\LaravelLocalization)

@php
    $isArabic = app()->getLocale() === 'ar';
    $homeUrl = route('home', ['locale' => $isArabic ? null : app()->getLocale()]);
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
    <div class="site-container flex min-h-23 items-center justify-between gap-4 min-[1320px]:min-h-27">
        <a href="{{ $homeUrl }}" class="shrink-0 rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-gold">
            <img src="{{ asset('images/mola/logo-light.svg') }}" alt="{{ __('website.brand.name') }}" class="h-9 w-auto min-[380px]:h-11 sm:h-13">
        </a>

        <nav aria-label="{{ __('website.navigation.main') }}" class="hidden min-[1320px]:block">
            <ul class="flex items-center gap-3.5 whitespace-nowrap text-base rtl:text-lg">
                <li>
                    <a href="{{ $homeUrl }}" aria-current="page" class="relative py-3 font-bold after:absolute after:start-1/2 after:top-full after:h-3 after:w-0.5 after:rounded-full after:bg-site-red focus-visible:outline-2 focus-visible:outline-site-gold">
                        {{ __('website.navigation.home') }}
                    </a>
                </li>
                @foreach ($sections as $section)
                    <li>{{ __($section) }}</li>
                @endforeach
            </ul>
        </nav>

        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ LaravelLocalization::getLocalizedURL($isArabic ? 'en' : false, request()->fullUrl(), [], true) }}"
                hreflang="{{ $isArabic ? 'en' : 'ar' }}"
                lang="{{ $isArabic ? 'en' : 'ar' }}"
                aria-label="{{ $isArabic ? 'English' : 'العربية' }}"
                class="inline-flex min-h-10 items-center gap-2 rounded-full bg-site-ink px-3.5 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-gold">
                <img src="{{ asset('images/mola/site/globe.svg') }}" alt="" width="19" height="19">
                {{ $isArabic ? 'EN' : 'عربي' }}
            </a>

            <details class="min-[1320px]:hidden">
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
                        <li><a href="{{ $homeUrl }}" aria-current="page" class="block rounded-md bg-site-red/10 px-3 py-2 font-semibold text-site-red focus-visible:outline-2 focus-visible:outline-site-red">{{ __('website.navigation.home') }}</a></li>
                        @foreach ($sections as $section)
                            <li class="px-3 py-2 text-site-muted">{{ __($section) }}</li>
                        @endforeach
                    </ul>
                </nav>
            </details>
        </div>
    </div>
</header>
