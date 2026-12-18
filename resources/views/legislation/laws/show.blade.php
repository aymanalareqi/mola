@use(App\Support\PublicUrl)

@php
    $indexUrl = PublicUrl::route('legislation.laws.index');
    $details = [
        'website.laws.authority' => $law->issuingOrganization?->name,
        'website.laws.year' => $law->issued_year,
        'website.laws.number' => $law->document_number,
        'website.laws.legislation_type' => __('website.laws.law'),
    ];
@endphp

<x-site.layout :title="$law->title">
    <div class="law-reader site-container space-y-4 py-9">
        <x-site.page-heading class="site-page-heading--ministry mb-8 print:border-0 print:bg-none print:px-0">
            <x-slot:breadcrumb>
                <nav class="flex flex-wrap gap-2 text-sm print:hidden" aria-label="{{ __('website.laws.breadcrumb') }}">
                    <a href="{{ $indexUrl }}" class="hover:underline">{{ __('website.navigation.legislation') }}</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ $indexUrl }}" class="hover:underline">{{ __('website.legislation.laws') }}</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page" class="font-medium text-site-night">{{ __('website.laws.law_details') }}</span>
                </nav>
            </x-slot:breadcrumb>
            {{ $law->title }}
        </x-site.page-heading>

        <section class="rounded-2xl border border-site-border bg-white p-5 sm:p-8 print:border-0 print:p-0" aria-labelledby="law-information">
            <h2 id="law-information" class="flex items-center gap-3 border-b border-site-border pb-6 text-xl font-semibold text-site-night">
                <span class="h-7 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                {{ __('website.laws.information') }}
            </h2>

            <div class="mt-5 flex flex-wrap items-center justify-between gap-6">
                <dl class="grid grid-cols-2 gap-x-8 gap-y-4 sm:grid-cols-4 lg:gap-x-20">
                    @foreach ($details as $label => $value)
                        <div>
                            <dt class="text-sm text-site-muted">{{ __($label) }}</dt>
                            <dd class="mt-2 font-semibold text-site-night">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>

                <div x-data class="flex flex-wrap gap-2.5 print:hidden">
                    <button type="button" x-on:click="window.print()"
                        class="min-h-12 rounded-lg border border-site-night px-6 text-sm font-semibold text-site-night hover:bg-site-paper focus-visible:outline-2 focus-visible:outline-site-red">
                        {{ __('website.legislation.print') }}
                    </button>
                    @if ($hasPdf)
                        <a href="{{ PublicUrl::route('legislation.laws.pdf', ['slug' => $law->slug]) }}"
                            class="inline-flex min-h-12 items-center rounded-lg border border-site-red px-5 text-sm font-semibold text-site-red hover:bg-site-red/5 focus-visible:outline-2 focus-visible:outline-site-red">
                            {{ __('website.legislation.pdf') }}
                        </a>
                    @endif
                </div>
            </div>
        </section>

        <article class="rounded-2xl border border-site-border bg-white p-5 sm:p-6 print:border-0 print:p-0" aria-labelledby="law-content">
            <h2 id="law-content" class="flex items-center gap-3 border-b border-site-border pb-6 text-xl font-semibold text-site-night">
                <span class="h-7 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                {{ __('website.laws.content') }}
            </h2>

            @forelse ($law->sections as $section)
                <section class="mt-6 wrap-break-word">
                    <h3 class="text-xl font-semibold text-site-red print:break-after-avoid">{{ $section->title }}</h3>
                    <div class="mt-2 divide-y divide-site-border/60">
                        @forelse ($section->articles as $article)
                            <section id="article-{{ $article->id }}" class="scroll-mt-4 py-5 print:break-inside-avoid">
                                <h4 class="font-semibold text-site-night">
                                    {{ __('website.legislation.article_number', ['number' => $article->number]) }}
                                    @if ($article->title)
                                        <span>— {{ $article->title }}</span>
                                    @endif
                                </h4>
                                <p class="mt-2 leading-relaxed whitespace-pre-line">{{ $article->body }}</p>
                            </section>
                        @empty
                            <p class="py-5 text-site-muted">{{ __('website.legislation.empty') }}</p>
                        @endforelse
                    </div>
                </section>
            @empty
                <p class="py-5 text-site-muted">{{ __('website.legislation.empty') }}</p>
            @endforelse

            <div class="print:hidden">
                <x-site.share-links :url="PublicUrl::route('legislation.laws.show', ['slug' => $law->slug])" />
            </div>
        </article>
    </div>
</x-site.layout>
