@use(App\Support\MediaContent)
@use(App\Support\PublicUrl)
@use(Illuminate\Support\Facades\Storage)

<x-site.layout :seo-record="$article" :title="$article->title">
    <div class="site-container py-9">
        <x-site.page-heading class="site-page-heading--ministry">
            <x-slot:breadcrumb>
                {{ __('website.navigation.media_center') }}
                <span aria-hidden="true"> / </span>
                <a href="{{ $section === 'awareness' ? PublicUrl::route('home').'#home-awareness-title' : PublicUrl::route($section.'.index') }}" class="rounded hover:underline focus-visible:outline-2 focus-visible:outline-site-red">{{ __('website.'.$section.'.title') }}</a>
            </x-slot:breadcrumb>
            {{ $article->title }}
        </x-site.page-heading>

        <div @class(['mt-8 grid gap-6', 'lg:grid-cols-[minmax(0,900fr)_minmax(0,416fr)]' => $related->isNotEmpty()])>
            <article class="min-w-0 rounded-2xl border border-site-border px-4 pt-4 pb-6 sm:px-8">
                <div class="space-y-3">
                    @if ($section !== 'awareness' && ($date = $article->displayDate()))
                        <time datetime="{{ $date->toDateString() }}" class="block text-sm font-medium text-site-red">{{ $date->translatedFormat('l · Y/m/d') }}</time>
                    @endif
                    @if ($article->summary)
                        <p class="text-xl font-semibold text-site-night">{{ $article->summary }}</p>
                    @endif
                    <div class="leading-[1.85] text-site-muted">{{ MediaContent::render($article->body) }}</div>
                </div>
                @if ($article->cover_path)
                    <img src="{{ Storage::url($article->cover_path) }}" alt="" loading="lazy" class="mx-auto mt-6 aspect-[691/396] w-full max-w-[691px] rounded-2xl object-cover brightness-80">
                @endif
                @if ($section === 'news')
                    <x-site.news-attachments :article="$article" />
                @endif
                <x-site.share-links :url="$article->publicUrl()" />
            </article>

            @if ($related->isNotEmpty())
                <aside aria-labelledby="more-media-title">
                    <h2 id="more-media-title" class="mb-2.5 flex items-center gap-2.5 font-bold text-site-night">
                        <span class="h-[22px] w-1.25 rounded-sm bg-site-red" aria-hidden="true"></span>
                        {{ __('website.'.$section.'.related') }}
                    </h2>
                    <ul class="grid gap-2.5">
                        @foreach ($related as $item)
                            <li data-card-reveal>@if ($section === 'press-releases')
                                <a href="{{ $item->publicUrl() }}" class="block rounded-xl bg-site-paper p-4 font-semibold hover:underline focus-visible:outline-2 focus-visible:outline-site-red">{{ $item->title }}</a>
                            @else
                                <x-site.news-side-card :article="$item" :show-date="$section !== 'awareness'" compact />
                            @endif</li>
                        @endforeach
                    </ul>
                </aside>
            @endif
        </div>
    </div>
</x-site.layout>
