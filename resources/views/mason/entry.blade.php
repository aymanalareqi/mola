<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ __('Page content') }}</title>
        @vite('resources/css/app.css')
        @masonEntryStyles
    </head>
    <body class="bg-white text-site-ink">
        @include('mason::iframe-entry-content', ['blocks' => $blocks])
    </body>
</html>
