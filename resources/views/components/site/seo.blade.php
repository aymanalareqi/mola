@use(App\Models\GazetteIssue)
@use(App\Models\MediaPost)
@use(App\Support\MediaContent)
@use(App\Support\SiteSettings)
@use(Illuminate\Support\Facades\Storage)
@use(Illuminate\Support\Str)

@props(['settings', 'record' => null, 'pageTitle' => null])

@php
    $site = $settings->localized('site_name');
    $pages = collect($settings->values['seo_pages'])->keyBy('route');
    $defaults = $pages->get('default', []);
    $route = str_replace('.localized.', '.', request()->route()?->getName() ?? '');
    $page = $record ? ($record->seo?->attributesToArray() ?? []) : $pages->get($route, []);
    $read = static fn (array $data, string $key) => trim(SiteSettings::translation($data[$key] ?? []));
    $heading = $read($page, 'title') ?: ($record?->title ?: (string) $pageTitle);
    $heading = $heading ?: ($read($defaults, 'title') ?: $site);
    $fullTitle = $heading === $site ? $site : $heading.' | '.$site;
    $excerpt = $record?->summary ?? $record?->description ?? $record?->body ?? '';
    $description = $read($page, 'description') ?: (Str::limit(MediaContent::text($excerpt), 160) ?: ($read($defaults, 'description') ?: $settings->localized('footer_description')));
    $keywords = $read($page, 'keywords') ?: $read($defaults, 'keywords');
    $path = ($page['og_image'] ?? null) ?: $record?->cover_path ?: $record?->thumbnail_path ?: ($defaults['og_image'] ?? null);
    $image = $path ? url(Storage::disk('uploads')->url($path)) : null;
    $canonical = $record instanceof GazetteIssue ? $record->publicUrl() : request()->url();
    if (! $record && request()->integer('page') > 1) {
        $canonical .= '?page='.request()->integer('page');
    }
@endphp

<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $description }}">
@if ($keywords)
    <meta name="keywords" content="{{ $keywords }}">
@endif
@if ($route === 'search.index')
    <meta name="robots" content="noindex,follow">
@endif
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:site_name" content="{{ $site }}">
<meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_YE' : 'en_US' }}">
<meta property="og:type" content="{{ $record instanceof MediaPost ? 'article' : 'website' }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta name="twitter:card" content="{{ $image ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $description }}">
@if ($image)
    <meta property="og:image" content="{{ $image }}">
    <meta name="twitter:image" content="{{ $image }}">
@endif
