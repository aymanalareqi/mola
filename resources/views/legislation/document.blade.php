@use(App\Enums\LegalCatalog)
@use(App\Support\MediaContent)
@use(App\Support\PublicUrl)

@php
    $routePrefix = 'legislation.'.$catalog->value;
    $catalogLabel = __('website.'.$routePrefix);
    $indexUrl = PublicUrl::route($routePrefix.'.index');
    $isRegulation = $catalog === LegalCatalog::Regulations;
    $isDecision = $catalog === LegalCatalog::Decisions;
    $headingPrefix = $isDecision ? 'website.decisions' : ($catalog === LegalCatalog::Laws ? 'website.laws' : 'website.regulations');
    $isInternationalInstrument = $catalog->isInternationalInstrument();
    $details = [
        'website.laws.authority' => $document->issuingOrganization?->name,
        'website.laws.year' => $document->issued_year,
        ($isRegulation ? 'website.regulations.number' : 'website.laws.number') => $document->document_number,
        ($isRegulation ? 'website.regulations.type' : 'website.laws.legislation_type') => $isRegulation
            ? $document->documentType?->name
            : __('website.laws.law'),
    ];
    if ($isDecision) {
        $details = [
            'website.laws.authority' => $document->issuingOrganization?->name,
            'website.decisions.date' => $document->issued_on?->format('Y-m-d'),
            'website.decisions.number' => $document->document_number,
            'website.decisions.category' => $document->category?->name,
        ];
    }
    if ($isInternationalInstrument) {
        $details = array_filter([
            'website.laws.authority' => $document->issuingOrganization?->name,
            'website.agreements.type' => $document->{$catalog->typeRelationship()}?->name,
            'website.agreements.year' => $document->signed_year,
            'website.agreements.parties' => $document->agreementParties->pluck('name')->join(app()->getLocale() === 'ar' ? '، ' : ', '),
            'website.agreements.subject' => $document->subject,
            'website.agreements.ratification' => $document->ratification_status
                ? __('website.agreements.ratification_'.$document->ratification_status->value)
                : null,
        ], fn ($value) => filled($value));
    }
    $detailLabel = __(match ($catalog) {
        LegalCatalog::Laws => 'website.laws.law_details',
        LegalCatalog::Regulations => 'website.regulations.details',
        LegalCatalog::Agreements => 'website.agreements.details',
        LegalCatalog::Treaties => 'website.treaties.details',
        LegalCatalog::Decisions => 'website.decisions.details',
    });
@endphp

<x-site.layout :seo-record="$document" :title="$document->title">
    <div class="law-reader site-container space-y-4 py-9">
        <x-site.page-heading class="site-page-heading--ministry mb-8 print:border-0 print:bg-none print:px-0">
            <x-slot:breadcrumb>
                <nav class="flex flex-wrap gap-2 text-sm print:hidden" aria-label="{{ __('website.laws.breadcrumb') }}">
                    <a href="{{ PublicUrl::route('legislation.laws.index') }}" class="hover:underline">{{ __('website.navigation.legislation') }}</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ $indexUrl }}" class="hover:underline">{{ $catalogLabel }}</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page" class="font-medium text-site-night">{{ $detailLabel }}</span>
                </nav>
            </x-slot:breadcrumb>
            {{ $document->title }}
        </x-site.page-heading>

        <section @class([
            'rounded-2xl border border-site-border bg-white p-5 print:border-0 print:p-0',
            'sm:p-[34px]' => $isInternationalInstrument,
            'sm:p-8' => ! $isInternationalInstrument,
        ]) aria-labelledby="law-information">
            <h2 id="law-information" @class([
                'flex items-center gap-3 border-b border-site-border pb-6 font-semibold text-site-night',
                'text-2xl' => $isInternationalInstrument,
                'text-xl' => ! $isInternationalInstrument,
            ])>
                <span class="h-7 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                {{ __($headingPrefix.'.information') }}
            </h2>

            <div class="mt-5 flex flex-wrap items-center justify-between gap-6">
                <dl @class([
                    'grid min-w-0 grid-cols-2 gap-x-8 gap-y-4 wrap-break-word',
                    'w-full wrap-break-word sm:grid-cols-3 lg:w-auto lg:flex-1 xl:flex xl:flex-wrap xl:gap-x-11' => $isInternationalInstrument,
                    'sm:grid-cols-4 lg:gap-x-20' => ! $isInternationalInstrument,
                ])>
                    @foreach ($details as $label => $value)
                        <div @class(['min-w-0', 'xl:max-w-[32ch]' => $isInternationalInstrument])>
                            <dt @class(['text-site-muted', 'text-base font-medium' => $isInternationalInstrument, 'text-sm' => ! $isInternationalInstrument])>{{ __($label) }}</dt>
                            <dd @class(['font-semibold text-site-night', 'mt-2.5 text-lg' => $isInternationalInstrument, 'mt-2' => ! $isInternationalInstrument])>{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>

                <div x-data class="flex max-w-full shrink-0 flex-wrap gap-2.5 print:hidden">
                    @if ($isDecision && $document->officialSource())
                        <a href="{{ $document->officialSource() }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex min-h-12 items-center rounded-lg border border-site-red px-5 font-semibold text-site-red hover:bg-site-paper">
                            {{ __('website.decisions.source') }}
                        </a>
                    @endif
                    <button type="button" x-on:click="window.print()"
                        @class([
                            'min-h-12 border border-site-night px-5 font-semibold text-site-night hover:bg-site-paper focus-visible:outline-2 focus-visible:outline-site-red',
                            'min-w-28 rounded-[10px] text-base' => $isInternationalInstrument,
                            'rounded-lg text-sm' => ! $isInternationalInstrument,
                        ])>
                        {{ __('website.legislation.print') }}
                    </button>
                    @if ($hasPdf)
                        <a href="{{ PublicUrl::route($routePrefix.'.pdf', ['slug' => $document->slug]) }}"
                            @class([
                                'inline-flex min-h-12 items-center justify-center border border-site-red px-5 font-semibold text-site-red hover:bg-site-red/5 focus-visible:outline-2 focus-visible:outline-site-red',
                                'min-w-28 rounded-[10px] text-base' => $isInternationalInstrument,
                                'rounded-lg text-sm' => ! $isInternationalInstrument,
                            ])>
                            {{ __('website.legislation.pdf') }}
                        </a>
                    @endif
                </div>
            </div>
        </section>

        <article @class([
            'border border-site-border bg-white p-5 sm:p-6 print:border-0 print:p-0',
            'rounded-[14px]' => $isInternationalInstrument,
            'rounded-2xl' => ! $isInternationalInstrument,
        ]) aria-labelledby="law-content">
            <h2 id="law-content" @class([
                'flex items-center gap-3 border-b border-site-border pb-6 font-semibold text-site-night',
                'text-2xl' => $isInternationalInstrument,
                'text-xl' => ! $isInternationalInstrument,
            ])>
                <span class="h-7 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                {{ __($headingPrefix.'.content') }}
            </h2>

            @if ($isDecision)
                @if ($document->summary)
                    <p class="mt-5 rounded-lg bg-site-paper p-4 whitespace-pre-line wrap-break-word">{{ $document->summary }}</p>
                @endif
                <div class="mt-5 text-lg leading-9 whitespace-pre-wrap wrap-break-word">{{ $document->decision_text }}</div>
            @endif

            @if (($isRegulation || ($isInternationalInstrument && $document->sections->isEmpty())) && $document->summary)
                <p class="mt-5 leading-relaxed wrap-break-word whitespace-pre-line">{{ $document->summary }}</p>
            @endif

            @if ($implementedLaw)
                <p class="mt-5 flex flex-wrap items-baseline gap-x-3 rounded-lg bg-site-paper px-4 py-3">
                    <span class="text-sm text-site-muted">{{ __('website.regulations.implemented_law') }}</span>
                    <a href="{{ PublicUrl::route('legislation.laws.show', ['slug' => $implementedLaw->slug]) }}"
                        class="min-w-0 font-semibold wrap-break-word text-site-red underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-site-red">
                        {{ $implementedLaw->title }}
                    </a>
                    <span class="text-sm text-site-muted">
                        {{ __('website.laws.number_value', ['number' => $implementedLaw->document_number]) }}
                        <span aria-hidden="true">•</span>
                        {{ $implementedLaw->issued_year }}
                    </span>
                </p>
            @endif

            @forelse ($document->sections as $section)
                <section class="mt-6 wrap-break-word">
                    <h3 @class([
                        'font-semibold text-site-red print:break-after-avoid',
                        'text-[22px]' => $isInternationalInstrument,
                        'text-xl' => ! $isInternationalInstrument,
                    ])>{{ $section->title }}</h3>
                    <div @class(['divide-y', 'mt-8 divide-[#f2f1ee]' => $isInternationalInstrument, 'mt-2 divide-site-border/60' => ! $isInternationalInstrument])>
                        @forelse ($section->articles as $article)
                            <section id="article-{{ $article->id }}" @class([
                                'scroll-mt-4 print:break-inside-avoid',
                                'py-6 first:pt-0 last:pb-0' => $isInternationalInstrument,
                                'py-5' => ! $isInternationalInstrument,
                            ])>
                                <h4 @class(['font-semibold text-site-night', 'text-xl' => $isInternationalInstrument])>
                                    @if ($isInternationalInstrument && $article->title)
                                        {{ $article->title }}
                                    @else
                                        {{ __('website.legislation.article_number', ['number' => $article->number]) }}
                                        @if ($article->title)
                                            <span>— {{ $article->title }}</span>
                                        @endif
                                    @endif
                                </h4>
                                <div @class([
                                    'mt-2.5 text-lg leading-normal' => $isInternationalInstrument,
                                    'mt-2 leading-relaxed' => ! $isInternationalInstrument,
                                ])>{{ MediaContent::render($article->body) }}</div>
                            </section>
                        @empty
                            <p class="py-5 text-site-muted">{{ __('website.legislation.empty') }}</p>
                        @endforelse
                    </div>
                </section>
            @empty
                @if (! $isDecision && (! $isInternationalInstrument || blank($document->summary)))
                    <p class="py-5 text-site-muted">{{ __('website.legislation.empty') }}</p>
                @endif
            @endforelse

            <div class="print:hidden">
                <x-site.share-links :url="PublicUrl::route($routePrefix.'.show', ['slug' => $document->slug])"
                    :label="$isInternationalInstrument ? __('website.agreements.share') : null" />
            </div>
        </article>
    </div>
</x-site.layout>
