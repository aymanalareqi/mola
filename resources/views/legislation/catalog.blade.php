@use(App\Support\PublicUrl)

@php
    $routePrefix = 'legislation.'.$catalog->value;
    $catalogLabel = __('website.'.$routePrefix);
    $indexUrl = PublicUrl::route($routePrefix.'.index');
    $isInternationalInstrument = $catalog->isInternationalInstrument();
    $isDecision = $catalog === \App\Enums\LegalCatalog::Decisions;
    $searchLabel = __($isDecision ? 'website.decisions.search' : 'website.laws.search');
    $categoryLabel = __($isDecision ? 'website.decisions.category' : 'website.laws.category');
    $yearLabel = __($isInternationalInstrument ? 'website.agreements.year' : 'website.laws.year');
    $fieldClass = 'w-full min-w-0 border border-site-border bg-white focus-visible:outline-2 focus-visible:outline-site-red';
    $fieldClass .= $isInternationalInstrument ? ' h-[50px] rounded-[9px] px-4 text-base' : ' h-12 rounded-lg px-3 text-sm';
@endphp

<x-site.layout :title="$catalogLabel">
    <div class="site-container py-9">
        <x-site.page-heading class="site-page-heading--ministry">
            {{ __('website.navigation.legislation') }}
            <x-slot:description>{{ __('website.legislation.description') }}</x-slot>
        </x-site.page-heading>

        <div class="mt-8 grid items-start gap-6 lg:grid-cols-[264px_minmax(0,1fr)] lg:gap-[30px]">
            @include('legislation.navigation')

            <div class="grid min-w-0 gap-4">
                <section @class(['rounded-2xl border border-site-border bg-white p-5', 'sm:p-[34px]' => $isInternationalInstrument, 'sm:p-8' => ! $isInternationalInstrument]) aria-labelledby="catalog-heading">
                    <h2 id="catalog-heading" @class([
                        'flex items-center gap-3 border-b border-site-border text-2xl font-semibold text-site-night',
                        'pb-6' => $isInternationalInstrument,
                        'pb-5' => ! $isInternationalInstrument,
                    ])>
                        <span class="h-7 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                        {{ $catalogLabel }}
                    </h2>

                    <form action="{{ $indexUrl }}" method="get" role="search" @class([
                        'mt-4 grid gap-3 sm:grid-cols-2',
                        'xl:gap-4 xl:grid-cols-[minmax(0,1fr)_repeat(3,minmax(0,10rem))_7rem]' => $isInternationalInstrument,
                        'xl:grid-cols-[minmax(0,2fr)_repeat(3,minmax(0,1fr))_7rem]' => ! $isInternationalInstrument,
                    ])>
                        @if ($isInternationalInstrument && $category !== null)
                            <input type="hidden" name="category" value="{{ $category }}">
                        @endif
                        <label class="min-w-0">
                            <span class="sr-only">{{ $searchLabel }}</span>
                            <input type="search" name="q" value="{{ $search }}" maxlength="100"
                                placeholder="{{ $searchLabel }}" class="{{ $fieldClass }}">
                        </label>
                        <label class="relative min-w-0">
                            <span class="sr-only">{{ $categoryLabel }}</span>
                            <select name="{{ $isInternationalInstrument ? 'type' : 'category' }}" class="{{ $fieldClass }} appearance-none pe-9">
                                <option value="">{{ $categoryLabel }}</option>
                                @foreach ($types as $option)
                                    <option value="{{ $option->id }}" @selected($type === $option->id)>{{ $option->name }}</option>
                                @endforeach
                            </select>
                            <x-site.icon name="icons/chevron-down" class="size-6 text-site-muted pointer-events-none absolute end-2 top-1/2 -translate-y-1/2" />
                        </label>
                        <label class="relative min-w-0">
                            <span class="sr-only">{{ $yearLabel }}</span>
                            <select name="year" class="{{ $fieldClass }} appearance-none pe-9">
                                <option value="">{{ $yearLabel }}</option>
                                @foreach ($years as $option)
                                    <option value="{{ $option }}" @selected($year === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                            <x-site.icon name="icons/chevron-down" class="size-6 text-site-muted pointer-events-none absolute end-2 top-1/2 -translate-y-1/2" />
                        </label>
                        <label class="relative min-w-0">
                            <span class="sr-only">{{ __('website.laws.authority') }}</span>
                            <select name="authority" class="{{ $fieldClass }} appearance-none pe-9">
                                <option value="">{{ __('website.laws.authority') }}</option>
                                @foreach ($authorities as $option)
                                    <option value="{{ $option->id }}" @selected($authority === $option->id)>{{ $option->name }}</option>
                                @endforeach
                            </select>
                            <x-site.icon name="icons/chevron-down" class="size-6 text-site-muted pointer-events-none absolute end-2 top-1/2 -translate-y-1/2" />
                        </label>
                        <button type="submit" @class([
                            'bg-site-red px-5 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red',
                            'h-[50px] rounded-[10px]' => $isInternationalInstrument,
                            'h-12 rounded-lg' => ! $isInternationalInstrument,
                        ])>
                            {{ __('website.news.search_button') }}
                        </button>
                    </form>
                    @if ($search !== '' || $category !== null || $type !== null || $year !== null || $authority !== null)
                        <a href="{{ $indexUrl }}" class="mt-4 inline-block text-sm font-semibold text-site-red hover:underline">
                            {{ __('website.legislation.clear') }}
                        </a>
                    @endif
                </section>

                <div @class([
                    'grid grid-cols-1 gap-x-4 border border-site-border bg-white p-5 sm:grid-cols-2 sm:p-6 xl:grid-cols-3',
                    'gap-y-6 rounded-[14px]' => $isInternationalInstrument,
                    'gap-y-4 rounded-2xl' => ! $isInternationalInstrument,
                ])>
                    @forelse ($documents as $document)
                        <article data-card-reveal @class([
                            'relative flex min-w-0 flex-col rounded-2xl border border-site-border bg-white px-4',
                            'py-6 xl:min-h-[262px]' => $isInternationalInstrument,
                            'py-5' => ! $isInternationalInstrument,
                        ])>
                            <div @class(['flex grow flex-col', 'px-2' => ! $isInternationalInstrument])>
                                <p @class(['text-sm leading-[22px] text-site-red', 'font-medium' => $isInternationalInstrument])>{{ $document->{$typeRelationship}?->name }}</p>
                                <h3 @class([
                                    'mt-4 font-semibold wrap-break-word text-site-night',
                                    'text-[22px] leading-[34px]' => $isInternationalInstrument,
                                    'text-lg leading-relaxed' => ! $isInternationalInstrument,
                                ])>{{ $document->title }}</h3>
                                @if ($document->summary)
                                    <p @class([
                                        'mb-4 line-clamp-3 wrap-break-word text-site-muted',
                                        'mt-2.5 text-base leading-normal' => $isInternationalInstrument,
                                        'mt-2 text-sm leading-relaxed' => ! $isInternationalInstrument,
                                    ])>{{ $document->summary }}</p>
                                @endif
                            </div>

                            <div @class([
                                'mt-2 flex flex-wrap items-center gap-x-1.5 gap-y-1 text-sm leading-[22px] text-site-muted',
                                'pb-2.5' => $isInternationalInstrument,
                                'px-2 pb-3' => ! $isInternationalInstrument,
                            ])>
                                @if ($document->document_number)
                                    <span>{{ __('website.laws.number_value', ['number' => $document->document_number]) }}</span>
                                    <span aria-hidden="true">•</span>
                                @endif
                                <span>{{ $isDecision ? $document->issued_on?->format('Y-m-d') : $document->{$yearColumn} }}</span>
                                @if ($document->issuingOrganization)
                                    <span aria-hidden="true">•</span>
                                    <span>{{ $document->issuingOrganization->name }}</span>
                                @endif
                            </div>

                            <a href="{{ PublicUrl::route($routePrefix.'.show', ['slug' => $document->slug]) }}"
                                aria-label="{{ __('website.laws.details_for', ['title' => $document->title]) }}"
                                @class([
                                    'flex items-center justify-center border-t border-site-border text-sm font-semibold text-site-red hover:underline focus-visible:outline-2 focus-visible:outline-site-red',
                                    'gap-2.5 pt-2.5 leading-6 after:absolute after:inset-0' => $isInternationalInstrument,
                                    'min-h-12 gap-3' => ! $isInternationalInstrument,
                                ])>
                                {{ __('website.laws.details') }}
                                <x-site.icon name="icons/arrow" class="size-6 text-site-red ltr:rotate-180" />
                            </a>
                        </article>
                    @empty
                        <p class="col-span-full py-8 text-center text-site-muted">{{ __('website.'.$catalog->value.'.empty') }}</p>
                    @endforelse
                </div>

                @if ($isInternationalInstrument)
                    {{ $documents->onEachSide(1)->links('components.site.pagination', [
                        'paginationLabel' => __('website.'.$catalog->value.'.pagination'),
                    ]) }}
                @else
                    {{ $documents->links() }}
                @endif
            </div>
        </div>
    </div>
</x-site.layout>
