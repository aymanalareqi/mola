@use(Mcamara\LaravelLocalization\Facades\LaravelLocalization)
@use(Illuminate\Support\Facades\Storage)

<x-site.layout :title="__('website.news.title')">
    <div class="site-container py-9">
        <x-site.news-heading>
            {{ __('website.navigation.media_center') }}
            <x-slot:description>{{ __('website.news.intro') }}</x-slot:description>
        </x-site.news-heading>

        <section class="mt-8" aria-labelledby="news-title">
            <div class="rounded-2xl border border-site-border p-4 sm:p-6">
                <h2 id="news-title" class="mb-4 flex items-center gap-2.5 text-2xl font-bold text-site-night">
                    <span class="h-7 w-1.25 rounded-sm bg-site-red" aria-hidden="true"></span>
                    {{ __('website.news.title') }}
                </h2>
                <form action="{{ LaravelLocalization::localizeURL(route('news.index')) }}" method="get" class="flex gap-3 border-t border-site-border pt-4" role="search">
                    <label for="news-search" class="sr-only">{{ __('website.news.search') }}</label>
                    <input id="news-search" name="q" type="search" value="{{ $search }}" maxlength="100" placeholder="{{ __('website.news.search') }}" class="min-w-0 flex-1 rounded-lg border border-site-border px-4 py-2.5 focus-visible:outline-2 focus-visible:outline-site-red">
                    <button class="min-h-12 rounded-lg bg-site-red px-5 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red">{{ __('website.news.search_button') }}</button>
                </form>
            </div>

            @if ($articles->isEmpty())
                <p class="mt-6 text-site-muted">{{ __('website.news.empty') }}</p>
            @else
                <ul class="mt-4 grid gap-6 sm:grid-cols-2">
                    @foreach ($articles as $article)
                        <li>
                            <a href="{{ $article->publicUrl() }}" class="group block h-full overflow-hidden rounded-2xl bg-white shadow-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red">
                                <img src="{{ Storage::url($article->cover_path) }}" loading="lazy" alt="" class="aspect-[1.94] w-full object-cover">
                                <div class="space-y-2 p-4">
                                    <time datetime="{{ $article->published_at->toDateString() }}" class="text-sm font-medium text-site-red">{{ $article->published_at->translatedFormat('l · Y/m/d') }}</time>
                                    <h3 class="text-xl leading-8 font-semibold wrap-break-word text-site-night group-hover:underline">{{ $article->title }}</h3>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>

                @if ($articles->hasPages())
                    <div class="mt-6">{{ $articles->links() }}</div>
                @endif
            @endif
        </section>
    </div>
</x-site.layout>
