@props(['seoRecord' => null, 'navigation' => null, 'searchTerm' => null, 'searchScope' => 'all'])
@use(App\Support\SiteNavigation)
@use(App\Support\SiteSettings)
@use(Mcamara\LaravelLocalization\Facades\LaravelLocalization)

@php
    $navigation ??= new SiteNavigation;
    $siteSettings ??= SiteSettings::current();
    $siteName = $siteSettings->localized('site_name');
@endphp

<!DOCTYPE html>
<html lang="{{ LaravelLocalization::getCurrentLocale() }}" dir="{{ LaravelLocalization::getCurrentLocaleDirection() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <x-site.seo :settings="$siteSettings" :record="$seoRecord" :page-title="$title ?? null" />
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/mola/emblem.svg') }}">
        @foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale)
            <link rel="alternate" hreflang="{{ $locale }}" href="{{ LaravelLocalization::getLocalizedURL($locale === 'ar' ? false : $locale, request()->url(), [], true) }}">
        @endforeach
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="flex min-h-dvh flex-col bg-site-paper text-site-ink antialiased">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:start-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-white focus:px-4 focus:py-3">
            {{ __('website.navigation.skip_to_content') }}
        </a>

        <div class="relative isolate flex flex-1 flex-col bg-white [--site-header-height:92px] xl:[--site-header-height:110px]">
            <x-site.header :navigation="$navigation" :settings="$siteSettings" :site-name="$siteName" :search-term="$searchTerm" :search-scope="$searchScope" />

            <main id="main-content" class="relative z-0 flex flex-1 flex-col" tabindex="-1">
                {{ $slot }}
            </main>
        </div>

        <x-site.footer :navigation="$navigation" :site-name="$siteName" :settings="$siteSettings" />
        @livewireScripts
    </body>
</html>
