@use(App\Enums\MinistryPage)
@use(App\Mason\Ministry\GallerySection)
@use(App\Mason\Ministry\VideoSection)
@use(App\Mason\MinistrySection)

@php
    $blocks = $page->masonContent();
    $articleLayout = match ($kind) {
        MinistryPage::Message => 'portrait',
        MinistryPage::Biography => 'biography',
        MinistryPage::Mandates => 'numbered',
        default => null,
    };
    [$media, $content] = collect($blocks)->partition(fn (array $block): bool => in_array(
        $block['attrs']['id'] ?? null, [GallerySection::getId(), VideoSection::getId()], true
    ));
    $hasMedia = $media->isNotEmpty();
    $singleText = $hasMedia && $content->count() === 1 && data_get($content->first(), 'attrs.id') === \App\Mason\Ministry\TextSection::getId();
    $contentHtml = mason($content->concat($media)->values()->all(), MinistrySection::bricks(), [
        'articleLayout' => $articleLayout ?? ($singleText ? 'text' : null),
        'publicPage' => true,
    ])->toUnsafeHtml();
@endphp

<x-site.layout :navigation="$navigation" :title="$page->title">
    <div class="site-container py-9">
        <x-site.page-heading class="site-page-heading--ministry">
            {{ $kind === null || $kind === MinistryPage::Overview ? $page->title : __('website.navigation.ministry') }}
            @if ($page->summary)
                <x-slot:description>{{ $page->summary }}</x-slot:description>
            @endif
        </x-site.page-heading>

        <div class="mt-8 grid items-start gap-6 lg:grid-cols-[264px_minmax(0,1fr)] lg:gap-[30px]">
            <x-site.ministry-navigation :pages="$navigation->ministryPages" :current-page="$page" />

            <div class="grid min-w-0 gap-4">
                @if (blank($contentHtml))
                    <x-site.ministry-empty-state />
                @elseif ($articleLayout || $hasMedia)
                    <article @class([
                        'grid min-w-0 grid-cols-1 gap-4',
                        'rounded-2xl border border-site-border bg-white p-5 sm:p-[34px]' => $articleLayout || $singleText,
                    ])>
                        {!! $contentHtml !!}
                        @if ($hasMedia)
                            <x-site.share-links :url="$page->publicUrl()" />
                        @endif
                    </article>
                @else
                    {!! $contentHtml !!}
                @endif

                @if (! $hasMedia || blank($contentHtml))
                    <x-site.share-links :url="$page->publicUrl()" />
                @endif
            </div>
        </div>
    </div>
</x-site.layout>
