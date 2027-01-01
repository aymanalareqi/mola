@use(App\Support\MediaContent)
@props(['entry', 'url'])

<div class="mb-5 space-y-3">
    <time datetime="{{ $entry->published_at->toDateString() }}" class="block text-sm font-medium text-site-red">{{ $entry->published_at->translatedFormat('l · Y/m/d') }}</time>
    <h2 class="text-xl leading-8 font-bold wrap-break-word text-site-night">{{ $entry->title }}</h2>
    @if ($entry->description)
        <div class="leading-7 text-site-muted">{{ MediaContent::render($entry->description) }}</div>
    @endif
</div>
{{ $slot }}
<x-site.share-links :url="$url" />
