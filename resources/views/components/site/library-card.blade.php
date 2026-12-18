@use(App\Support\PublicUrl)
@use(Illuminate\Support\Facades\Storage)
@props(['item'])

<article class="flex h-full min-w-0 flex-col gap-5 rounded-2xl border border-site-border bg-white p-4 sm:p-6">
    <div class="flex min-w-0 items-center gap-4 sm:gap-6">
        @if ($item->cover_path)
            <div class="relative grid aspect-[3/4] w-24 shrink-0 place-items-center sm:w-30">
                <img src="{{ asset('images/mola/site/legal-library/cover-backing.svg') }}" alt="" loading="lazy"
                    class="absolute top-[3.5%] left-1/2 h-[96.5%] w-auto max-w-none -translate-x-1/2 -scale-x-100 ltr:scale-x-100">
                <img src="{{ Storage::disk('uploads')->url($item->cover_path) }}" alt="" loading="lazy"
                    class="relative z-0 h-[93.5%] w-[89%] object-contain">
            </div>
        @endif
        <div class="min-w-0">
            <p class="text-sm font-semibold text-site-red">
                {{ $item->category->name }}
                @if ($item->publication_year)
                    <span aria-hidden="true"> • </span><span>{{ $item->publication_year }}</span>
                @endif
            </p>
            <h3 class="mt-2 wrap-break-word text-lg font-bold text-site-night sm:text-xl">{{ $item->title }}</h3>
            @if ($item->author_name)
                <p class="mt-1 wrap-break-word text-sm text-site-muted">{{ $item->author_name }}</p>
            @endif
            @if ($item->summary)
                <p class="mt-1 wrap-break-word text-sm leading-6 text-site-muted">{{ $item->summary }}</p>
            @endif
        </div>
    </div>

    @if ($item->downloadablePath() !== null)
        <div class="mt-auto">
            <a href="{{ PublicUrl::route('legal-library.download', ['slug' => $item->slug]) }}"
                aria-label="{{ __('website.publications.download_title', ['title' => $item->title]) }}"
                class="flex min-h-12 w-full items-center justify-center gap-2.5 rounded-[10px] border border-site-red/25 bg-site-red/8 px-4 font-bold text-site-red hover:bg-site-red/15 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
                {{ __('website.publications.download') }}
                <img src="{{ asset('images/mola/site/publications/download.svg') }}" alt="" width="24" height="24">
            </a>
        </div>
    @endif
</article>
