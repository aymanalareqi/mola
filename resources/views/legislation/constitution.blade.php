@use(App\Support\MediaContent)
@use(App\Support\PublicUrl)

@php
    $readerUrl = PublicUrl::route('legislation.index');
    $toolClass = 'grid min-h-12 place-items-center rounded-lg border border-[#e7e7e7] bg-white px-5 py-2 text-center font-medium hover:bg-site-paper focus-visible:outline-2 focus-visible:outline-site-red';
@endphp

<x-site.layout :seo-record="$document" :title="$document->title">
    <div class="constitution-reader site-container py-9">
        <x-site.page-heading class="site-page-heading--ministry print:hidden">
            {{ __('website.navigation.legislation') }}
            <x-slot:description>{{ __('website.legislation.description') }}</x-slot>
        </x-site.page-heading>

        <div class="mt-8 grid items-start gap-6 lg:grid-cols-[264px_minmax(0,1fr)] lg:gap-[30px] print:block print:mt-0">
            @include('legislation.navigation')

            <article class="grid min-w-0 gap-4 rounded-2xl border border-site-border bg-white p-5 sm:p-[34px] print:border-0 print:p-0"
                x-data="{
                    message: '',
                    async copy(value) {
                        try {
                            await navigator.clipboard.writeText(value);
                            this.message = $el.dataset.copied;
                        } catch {
                            this.message = $el.dataset.copyFailed;
                        }
                    }
                }"
                data-copied="{{ __('website.legislation.copied') }}"
                data-copy-failed="{{ __('website.legislation.copy_failed') }}">
                <header class="flex flex-wrap items-start justify-between gap-4 border-b border-site-border pb-5">
                    <div class="min-w-0">
                        <h2 class="flex items-start gap-3 text-2xl font-semibold wrap-break-word text-site-night">
                            <span class="mt-1 h-7 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                            {{ $document->title }}
                        </h2>
                        @if ($document->summary)
                            <p class="mt-1 ps-4 text-base text-site-muted">{{ $document->summary }}</p>
                        @endif
                    </div>
                    @if ($chapters->isNotEmpty())
                        <button type="button" x-on:click="$refs.toc.showModal()" aria-haspopup="dialog"
                            class="rounded-lg bg-site-night px-5 py-2.5 font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red print:hidden">
                            {{ __('website.legislation.toc') }}
                        </button>
                    @endif
                </header>

                <div class="flex flex-wrap items-center justify-between gap-3 rounded-[10px] bg-[#f2f1ee] p-4 print:hidden">
                    <p class="text-xl font-bold text-site-night">{{ __('website.legislation.reader') }}</p>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" x-on:click="copy(window.location.href)" class="{{ $toolClass }}">{{ __('website.legislation.share') }}</button>
                        <button type="button" x-on:click="window.print()" class="{{ $toolClass }}">{{ __('website.legislation.print') }}</button>
                        @if ($hasPdf)
                            <a href="{{ PublicUrl::route('legislation.pdf') }}" class="{{ $toolClass }} font-bold text-site-red">{{ __('website.legislation.pdf') }}</a>
                        @endif
                    </div>
                </div>

                @include('legislation.search')

                @if ($search !== '')
                    <div class="flex flex-wrap items-center justify-between gap-3 text-sm text-site-muted print:hidden">
                        <p>{{ __('website.legislation.results', ['query' => $search]) }}</p>
                        <a href="{{ $readerUrl }}" class="font-semibold text-site-red hover:underline">{{ __('website.legislation.clear') }}</a>
                    </div>
                @endif

                @forelse ($sections as $section)
                    <section id="chapter-{{ $section->id }}" class="grid min-w-0 scroll-mt-4 gap-4">
                        <header class="rounded-xl bg-site-border px-5 py-4 text-center">
                            <p class="text-sm font-semibold text-site-red">{{ __('website.legislation.chapter_number', ['number' => $section->number]) }}</p>
                            <h3 class="mt-2 text-2xl font-bold text-site-ink">{{ $section->title }}</h3>
                        </header>

                        @forelse ($section->articles as $article)
                            @php($articleUrl = PublicUrl::route('legislation.index', ['chapter' => (string) $section->id]).'#article-'.$article->id)
                            <section id="article-{{ $article->id }}" @class([
                                'scroll-mt-4 rounded-xl border border-[#efeeeb] px-5 py-6 sm:px-6',
                                'bg-site-paper' => $loop->even,
                            ])>
                                <h4 class="flex flex-wrap items-center gap-2 text-xl font-semibold text-site-night">
                                    <span class="h-7 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                                    {{ __('website.legislation.article_number', ['number' => $article->number]) }}
                                    @if ($article->title)
                                        <span class="wrap-break-word">{{ $article->title }}</span>
                                    @endif
                                </h4>
                                <div class="mt-4 leading-[1.8]">{{ MediaContent::render($article->body) }}</div>
                                <div class="mt-4 flex flex-wrap gap-4 text-sm font-medium text-site-red print:hidden">
                                    <button type="button" data-copy="{{ $article->body_text }}" x-on:click="copy($el.dataset.copy)" class="hover:underline">{{ __('website.legislation.copy_article') }}</button>
                                    <button type="button" data-copy="{{ $articleUrl }}" x-on:click="copy($el.dataset.copy)" class="hover:underline">{{ __('website.legislation.share_link') }}</button>
                                </div>
                            </section>
                        @empty
                            <p class="rounded-xl border border-site-border p-5 text-center text-site-muted">{{ __('website.legislation.empty') }}</p>
                        @endforelse
                    </section>
                @empty
                    <p class="rounded-xl border border-site-border p-6 text-center text-site-muted">{{ __('website.legislation.empty') }}</p>
                @endforelse

                @if ($search === '' && ($previous || $next))
                    <nav class="flex items-center justify-between gap-3 rounded-[10px] bg-[#f2f1ee] px-4 py-3 text-sm font-medium text-site-red print:hidden"
                        aria-label="{{ __('website.legislation.toc') }}">
                        @if ($previous)
                            <a href="{{ PublicUrl::route('legislation.index', ['chapter' => (string) $previous->id]) }}" class="flex items-center gap-2 hover:underline">
                                <x-site.icon name="icons/arrow" class="size-6 text-site-red rtl:rotate-180" />
                                {{ __('website.legislation.previous') }}
                            </a>
                        @endif
                        @if ($next)
                            <a href="{{ PublicUrl::route('legislation.index', ['chapter' => (string) $next->id]) }}" class="ms-auto flex items-center gap-2 hover:underline">
                                {{ __('website.legislation.next') }}
                                <x-site.icon name="icons/arrow" class="size-6 text-site-red ltr:rotate-180" />
                            </a>
                        @endif
                    </nav>
                @endif

                <p x-text="message" role="status" class="sr-only"></p>

                @if ($chapters->isNotEmpty())
                    <dialog x-ref="toc" x-on:click.self="$el.close()" aria-labelledby="constitution-toc-heading"
                        class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-[600px] max-h-[calc(100dvh-2rem)] overflow-y-auto rounded-2xl bg-white p-5 text-site-ink backdrop:bg-black/40 sm:p-6">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <h3 id="constitution-toc-heading" class="text-xl font-bold text-site-night">{{ __('website.legislation.toc') }}</h3>
                            <form method="dialog">
                                <button type="submit" autofocus aria-label="{{ __('website.legislation.close_toc') }}"
                                    class="grid size-10 place-items-center rounded-lg focus-visible:outline-2 focus-visible:outline-site-red">
                                    <x-site.icon name="icons/close" class="size-6 text-site-night" />
                                </button>
                            </form>
                        </div>

                        @include('legislation.search')

                        <ul class="mt-5 grid gap-2.5">
                            @foreach ($chapters as $entry)
                                <li @class(['rounded-lg px-4 py-3', 'bg-site-border' => $entry->is($chapter), 'bg-site-paper' => ! $entry->is($chapter)])>
                                    <a href="{{ PublicUrl::route('legislation.index', ['chapter' => (string) $entry->id]) }}" class="block rounded-sm focus-visible:outline-2 focus-visible:outline-site-red">
                                        <span class="block text-sm font-medium text-site-red">{{ __('website.legislation.chapter_number', ['number' => $entry->number]) }}</span>
                                        <span class="font-semibold">{{ $entry->title }}</span>
                                    </a>
                                    @if ($entry->articles->isNotEmpty())
                                        <ul class="mt-2 flex flex-wrap gap-2">
                                            @foreach ($entry->articles as $article)
                                                <li>
                                                    <a href="{{ PublicUrl::route('legislation.index', ['chapter' => (string) $entry->id]) }}#article-{{ $article->id }}"
                                                        x-on:click="$refs.toc.close()"
                                                        class="inline-block rounded-md bg-white px-2.5 py-1 text-sm text-site-red focus-visible:outline-2 focus-visible:outline-site-red">
                                                        {{ __('website.legislation.article_number', ['number' => $article->number]) }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </dialog>
                @endif
            </article>
        </div>
    </div>
</x-site.layout>
