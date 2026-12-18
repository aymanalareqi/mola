@use(App\Enums\LegalCatalog)
@use(App\Support\PublicUrl)

@php
    $routePrefix = 'legislation.'.$catalog->value;
    $catalogLabel = __('website.'.$routePrefix);
    $indexUrl = PublicUrl::route($routePrefix.'.index');
    $isAgreement = $catalog === LegalCatalog::Agreements;
    $yearLabel = __($isAgreement ? 'website.agreements.year' : 'website.laws.year');
    $fieldClass = 'h-12 w-full min-w-0 rounded-lg border border-site-border bg-white px-3 text-sm focus-visible:outline-2 focus-visible:outline-site-red';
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
                <section class="rounded-2xl border border-site-border bg-white p-5 sm:p-8" aria-labelledby="catalog-heading">
                    <h2 id="catalog-heading" class="flex items-center gap-3 border-b border-site-border pb-5 text-2xl font-semibold text-site-night">
                        <span class="h-7 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                        {{ $catalogLabel }}
                    </h2>

                    <form action="{{ $indexUrl }}" method="get" role="search" class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-[minmax(0,2fr)_repeat(3,minmax(0,1fr))_7rem]">
                        @if ($isAgreement && $category !== null)
                            <input type="hidden" name="category" value="{{ $category }}">
                        @endif
                        <label class="min-w-0">
                            <span class="sr-only">{{ __('website.laws.search') }}</span>
                            <input type="search" name="q" value="{{ $search }}" maxlength="100"
                                placeholder="{{ __('website.laws.search') }}" class="{{ $fieldClass }}">
                        </label>
                        <label class="relative min-w-0">
                            <span class="sr-only">{{ __('website.laws.category') }}</span>
                            <select name="{{ $isAgreement ? 'type' : 'category' }}" class="{{ $fieldClass }} appearance-none pe-9">
                                <option value="">{{ __('website.laws.category') }}</option>
                                @foreach ($types as $option)
                                    <option value="{{ $option->id }}" @selected($type === $option->id)>{{ $option->name }}</option>
                                @endforeach
                            </select>
                            <img src="{{ asset('images/mola/site/gazette/chevron.svg') }}" alt="" class="pointer-events-none absolute end-2 top-1/2 -translate-y-1/2">
                        </label>
                        <label class="relative min-w-0">
                            <span class="sr-only">{{ $yearLabel }}</span>
                            <select name="year" class="{{ $fieldClass }} appearance-none pe-9">
                                <option value="">{{ $yearLabel }}</option>
                                @foreach ($years as $option)
                                    <option value="{{ $option }}" @selected($year === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                            <img src="{{ asset('images/mola/site/gazette/chevron.svg') }}" alt="" class="pointer-events-none absolute end-2 top-1/2 -translate-y-1/2">
                        </label>
                        <label class="relative min-w-0">
                            <span class="sr-only">{{ __('website.laws.authority') }}</span>
                            <select name="authority" class="{{ $fieldClass }} appearance-none pe-9">
                                <option value="">{{ __('website.laws.authority') }}</option>
                                @foreach ($authorities as $option)
                                    <option value="{{ $option->id }}" @selected($authority === $option->id)>{{ $option->name }}</option>
                                @endforeach
                            </select>
                            <img src="{{ asset('images/mola/site/gazette/chevron.svg') }}" alt="" class="pointer-events-none absolute end-2 top-1/2 -translate-y-1/2">
                        </label>
                        <button type="submit" class="h-12 rounded-lg bg-site-red px-8 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
                            {{ __('website.news.search_button') }}
                        </button>
                    </form>
                    @if ($search !== '' || $category !== null || $type !== null || $year !== null || $authority !== null)
                        <a href="{{ $indexUrl }}" class="mt-4 inline-block text-sm font-semibold text-site-red hover:underline">
                            {{ __('website.legislation.clear') }}
                        </a>
                    @endif
                </section>

                <div class="grid grid-cols-1 gap-4 rounded-2xl border border-site-border bg-white p-5 sm:grid-cols-2 sm:p-6 xl:grid-cols-3">
                    @forelse ($documents as $document)
                        <article class="flex min-w-0 flex-col rounded-2xl border border-site-border bg-white px-4 py-5">
                            <div class="flex grow flex-col px-2">
                                <p class="text-sm text-site-red">{{ $document->{$typeRelationship}?->name }}</p>
                                <h3 class="mt-4 text-lg leading-relaxed font-semibold wrap-break-word text-site-night">{{ $document->title }}</h3>
                                @if ($document->summary)
                                    <p class="mt-2 mb-4 line-clamp-3 text-sm leading-relaxed wrap-break-word text-site-muted">{{ $document->summary }}</p>
                                @endif
                            </div>

                            <div class="mt-2 flex flex-wrap items-center gap-x-1.5 gap-y-1 px-2 pb-3 text-sm text-site-muted">
                                @if ($document->document_number)
                                    <span>{{ __('website.laws.number_value', ['number' => $document->document_number]) }}</span>
                                    <span aria-hidden="true">•</span>
                                @endif
                                <span>{{ $document->{$yearColumn} }}</span>
                                @if ($document->issuingOrganization)
                                    <span aria-hidden="true">•</span>
                                    <span>{{ $document->issuingOrganization->name }}</span>
                                @endif
                            </div>

                            <a href="{{ PublicUrl::route($routePrefix.'.show', ['slug' => $document->slug]) }}"
                                aria-label="{{ __('website.laws.details_for', ['title' => $document->title]) }}"
                                class="flex min-h-12 items-center justify-center gap-3 border-t border-site-border text-sm font-semibold text-site-red hover:underline focus-visible:outline-2 focus-visible:outline-site-red">
                                {{ __('website.laws.details') }}
                                <img src="{{ asset('images/mola/site/legislation/arrow.svg') }}" alt="" class="ltr:rotate-180">
                            </a>
                        </article>
                    @empty
                        <p class="col-span-full py-8 text-center text-site-muted">{{ __('website.'.$catalog->value.'.empty') }}</p>
                    @endforelse
                </div>

                {{ $documents->links() }}
            </div>
        </div>
    </div>
</x-site.layout>
