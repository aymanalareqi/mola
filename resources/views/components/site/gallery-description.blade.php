@props(['entry', 'url'])

<div class="mt-5 space-y-3">
    <time datetime="{{ $entry->published_at->toDateString() }}" class="block text-sm font-medium text-site-red">{{ $entry->published_at->translatedFormat('l · Y/m/d') }}</time>
    <h2 class="text-xl leading-8 font-bold wrap-break-word text-site-night">{{ $entry->title }}</h2>
    @if ($entry->description)
        <p class="leading-7 wrap-break-word whitespace-pre-line text-site-muted">{{ $entry->description }}</p>
    @endif
</div>
<x-site.share-links :url="$url" />
