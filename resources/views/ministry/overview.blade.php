@use(App\Enums\MinistryPage)
@use(App\Mason\Ministry\PortraitSection)
@use(App\Mason\MinistrySection)
@use(App\Support\PublicUrl)

@php
    $blocks = $page->masonContent();
    $isMessage = $kind === MinistryPage::Message;
    $hasMessagePortrait = $isMessage && collect($blocks)->contains(fn (array $block): bool =>
        ($block['attrs']['id'] ?? null) === PortraitSection::getId()
            && filled($block['attrs']['config']['image'] ?? null));
    $content = mason($blocks, MinistrySection::bricks(), ['inMessageCard' => $isMessage]);
@endphp

<x-site.layout :title="$page->title">
    <div class="site-container py-9">
        <x-site.page-heading>
            {{ $kind === MinistryPage::Overview ? $page->title : __('website.navigation.ministry') }}
            @if ($page->summary)
                <x-slot:description>{{ $page->summary }}</x-slot:description>
            @endif
        </x-site.page-heading>

        <div class="mt-8 grid items-start gap-6 lg:grid-cols-[264px_minmax(0,1fr)] lg:gap-[30px]">
            <x-site.ministry-navigation />

            <div class="grid min-w-0 gap-4">
                @if ($isMessage)
                    <article class="grid min-w-0 gap-4 rounded-2xl border border-site-border bg-white p-5 sm:p-[34px]">
                        {!! $content->toUnsafeHtml() !!}

                        <div @class(['md:ps-[calc(31%+1rem)]' => $hasMessagePortrait])>
                            <x-site.share-links :url="PublicUrl::route('ministry.message')" align-start />
                        </div>
                    </article>
                @else
                    {!! $content->toUnsafeHtml() !!}

                    @if (in_array($kind, [MinistryPage::Biography, MinistryPage::Mandates], true))
                        <x-site.share-links :url="PublicUrl::route('ministry.'.$kind->routeSuffix())" />
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-site.layout>
