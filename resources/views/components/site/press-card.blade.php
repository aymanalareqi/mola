@props(['article'])

<article class="rounded-2xl bg-site-paper p-5 sm:p-6">
    <h3 class="text-xl leading-8 font-bold wrap-break-word text-site-night">{{ $article->title }}</h3>
    <p class="mt-1 text-sm leading-6 text-site-muted">{{ $article->summary ?: \Illuminate\Support\Str::limit($article->body, 190) }}</p>

    <div class="mt-5 flex flex-wrap items-center justify-between gap-2 border-t border-site-border pt-4">
        @if ($date = $article->displayDate())
            <time datetime="{{ $date->toDateString() }}" class="flex items-center gap-2 text-sm text-site-muted">
                <img src="{{ asset('images/mola/site/media/release-calendar.svg') }}" alt="">
                {{ __('website.press-releases.published_on', ['date' => $date->format('Y/m/d')]) }}
            </time>
        @endif
        <a href="{{ $article->publicUrl() }}" class="inline-flex min-h-8 items-center gap-2.5 rounded text-sm font-semibold text-site-red hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
            {{ __('website.press-releases.details') }}
            <img src="{{ asset('images/mola/site/media/release-arrow.svg') }}" alt="" class="ltr:rotate-180">
        </a>
    </div>
</article>
