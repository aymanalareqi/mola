@use(Mcamara\LaravelLocalization\Facades\LaravelLocalization)
@use(Illuminate\Support\Facades\Storage)
@props(['news'])

@php($lead = $news->first())

<section class="bg-site-paper py-12 lg:pt-[79px] lg:pb-[55px]" aria-labelledby="home-news-title">
    <div class="site-container">
        <div class="flex flex-wrap items-center justify-between gap-x-5 gap-y-3">
            <h2 id="home-news-title" class="flex items-center gap-2.5 text-3xl font-bold text-site-night sm:text-[35px] sm:leading-[56px]">
                <span class="h-9.5 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                {{ __('website.news.ministry_news') }}
            </h2>
            <a href="{{ LaravelLocalization::localizeURL(route('news.index')) }}" class="inline-flex min-h-11 items-center gap-2.5 rounded font-medium text-site-red hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red">
                {{ __('website.news.view_all') }}
                <img src="{{ asset('images/mola/site/quick-links/arrow.svg') }}" width="24" height="24" alt="" class="ltr:rotate-180">
            </a>
        </div>
        <p class="mt-4 ps-4 text-site-muted">{{ __('website.news.intro') }}</p>

        <div @class(['mt-8 grid gap-6 lg:mt-[47px]', 'lg:grid-cols-[minmax(0,790fr)_minmax(0,526fr)]' => $news->count() > 1])>
            <a href="{{ $lead->publicUrl() }}" class="group relative isolate flex min-h-80 items-end overflow-hidden rounded-[18px] bg-site-night p-6 text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red sm:p-10 lg:min-h-[473px]">
                <img src="{{ Storage::url($lead->cover_path) }}" loading="lazy" alt="" class="absolute inset-0 -z-20 size-full object-cover">
                <span class="absolute inset-0 -z-10 bg-linear-to-b from-transparent from-15% to-site-night/90 to-75%" aria-hidden="true"></span>
                <div class="space-y-4">
                    <span class="block h-1 w-10 rounded-sm bg-site-gold" aria-hidden="true"></span>
                    <h3 class="max-w-107.5 text-2xl leading-snug font-bold wrap-break-word group-hover:underline sm:text-[28px] sm:leading-[38px]">{{ $lead->title }}</h3>
                    <time datetime="{{ $lead->published_at->toDateString() }}" class="block text-sm leading-[22px]">{{ $lead->published_at->format('Y/m/d') }}</time>
                </div>
            </a>

            @if ($news->count() > 1)
                <ul class="grid content-start gap-2.5">
                    @foreach ($news->skip(1) as $article)
                        <li><x-site.news-side-card :article="$article" /></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</section>
