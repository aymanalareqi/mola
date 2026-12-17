@use(Mcamara\LaravelLocalization\Facades\LaravelLocalization)
@use(Illuminate\Support\Facades\Storage)

<x-site.layout :title="$article->title">
    <div class="site-container py-9">
        <x-site.news-heading>
            <x-slot:breadcrumb>
                {{ __('website.navigation.media_center') }}
                <span aria-hidden="true"> / </span>
                <a href="{{ LaravelLocalization::localizeURL(route('news.index')) }}" class="rounded hover:underline focus-visible:outline-2 focus-visible:outline-site-red">{{ __('website.news.title') }}</a>
            </x-slot:breadcrumb>
            {{ $article->title }}
        </x-site.news-heading>

        <div @class(['mt-8 grid gap-6', 'lg:grid-cols-[minmax(0,900fr)_minmax(0,416fr)]' => $related->isNotEmpty()])>
            <article class="min-w-0 rounded-2xl border border-site-border px-4 pt-4 pb-6 sm:px-8">
                <img src="{{ Storage::url($article->cover_path) }}" alt="" fetchpriority="high" class="mx-auto aspect-[691/396] w-full max-w-[691px] rounded-2xl object-cover">
                <div class="mt-8 space-y-3">
                    <time datetime="{{ $article->published_at->toDateString() }}" class="block text-sm font-medium text-site-red">{{ $article->published_at->translatedFormat('l · Y/m/d') }}</time>
                    @if ($article->summary)
                        <p class="text-xl font-semibold text-site-night">{{ $article->summary }}</p>
                    @endif
                    <div class="leading-[1.85] wrap-break-word whitespace-pre-line text-site-muted">{{ $article->body }}</div>
                </div>
                <x-site.news-share :article="$article" />
            </article>

            @if ($related->isNotEmpty())
                <aside aria-labelledby="more-news-title">
                    <h2 id="more-news-title" class="mb-2.5 flex items-center gap-2.5 font-bold text-site-night">
                        <span class="h-[22px] w-1.25 rounded-sm bg-site-red" aria-hidden="true"></span>
                        {{ __('website.news.related') }}
                    </h2>
                    <ul class="grid gap-2.5">
                        @foreach ($related as $item)
                            <li><x-site.news-side-card :article="$item" compact /></li>
                        @endforeach
                    </ul>
                </aside>
            @endif
        </div>
    </div>
</x-site.layout>
