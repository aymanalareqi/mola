@use(App\Enums\MinistryPage)
@use(App\Mason\Ministry\PortraitSection)
@use(App\Mason\Ministry\GallerySection)
@use(App\Mason\MinistrySection)
@use(App\Support\PublicUrl)

@php
    $blocks = $page->masonContent();
    $isMessage = $kind === MinistryPage::Message;
    $hasMessagePortrait = $isMessage && collect($blocks)->contains(fn (array $block): bool =>
        ($block['attrs']['id'] ?? null) === PortraitSection::getId()
            && filled($block['attrs']['config']['image'] ?? null));
    $articleLayout = match ($kind) {
        MinistryPage::Message => 'portrait',
        MinistryPage::Biography => 'biography',
        MinistryPage::Mandates => 'numbered',
        default => null,
    };
    $gallery = $kind === MinistryPage::Biography
        ? array_filter($blocks, fn (array $block): bool => ($block['attrs']['id'] ?? null) === GallerySection::getId())
        : [];
    $content = mason(array_values(array_diff_key($blocks, $gallery)), MinistrySection::bricks(), [
        'articleLayout' => $articleLayout,
        'publicPage' => true,
    ]);
@endphp

<x-site.layout :title="$page->title">
    <div class="site-container py-9">
        <x-site.page-heading class="site-page-heading--ministry">
            {{ $kind === MinistryPage::Overview ? $page->title : __('website.navigation.ministry') }}
            @if ($page->summary)
                <x-slot:description>{{ $page->summary }}</x-slot:description>
            @endif
        </x-site.page-heading>

        <div class="mt-8 grid items-start gap-6 lg:grid-cols-[264px_minmax(0,1fr)] lg:gap-[30px]">
            <x-site.ministry-navigation :pages="$navigationPages" :icon-paths="$iconPaths" />

            <div class="grid min-w-0 gap-4">
                @if ($articleLayout)
                    <article class="grid min-w-0 gap-4 rounded-2xl border border-site-border bg-white p-5 sm:p-[34px]">
                        {!! $content->toUnsafeHtml() !!}

                        <div @class(['md:ps-[calc(31%+1rem)]' => $hasMessagePortrait])>
                            <x-site.share-links :url="PublicUrl::route('ministry.'.$kind->routeSuffix())" :align-start="$isMessage" />
                        </div>
                    </article>

                    @if ($gallery !== [])
                        {!! mason(array_values($gallery), MinistrySection::bricks(), ['publicPage' => true])->toUnsafeHtml() !!}
                    @endif
                @else
                    {!! $content->toUnsafeHtml() !!}
                @endif
            </div>
        </div>
    </div>
</x-site.layout>
