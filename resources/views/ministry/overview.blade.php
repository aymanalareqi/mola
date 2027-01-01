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
    // Use the translated page heading once, even if the page has several blocks.
    $primary = match ($kind) {
        MinistryPage::Overview => 'text',
        MinistryPage::Organization => 'organization',
        MinistryPage::Departments => 'departments',
        default => $articleLayout,
    };
    if ($primary && $content->isNotEmpty()) {
        $index = $content->search(fn ($block) => data_get($block, 'attrs.id') === MinistrySection::bricks()[$primary]::getId());
        if ($index === false && $kind !== MinistryPage::Overview) {
            $index = $content->keys()->first();
        }
        if ($index !== false) {
            $block = $content[$index];
            $block['attrs']['config']['title'] = [app()->getLocale() => $page->title];
            $content[$index] = $block;
        }
    }
    $contentHtml = mason($content->values()->all(), MinistrySection::bricks(), [
        'articleLayout' => $articleLayout ?? ($singleText ? 'text' : null),
        'publicPage' => true,
    ])->toUnsafeHtml();
    if ($hasMedia) {
        $contentHtml .= view('ministry.attachments', ['media' => $media, 'title' => $page->title])->render();
    }
@endphp

<x-site.layout :seo-record="$page" :navigation="$navigation" :title="$page->title">
    <div class="site-container py-9">
        <x-site.page-heading class="site-page-heading--ministry">
            {{ $page->title }}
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
