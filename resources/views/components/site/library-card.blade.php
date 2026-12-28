@use(App\Support\PublicUrl)
@use(Illuminate\Support\Facades\Storage)
@props(['item'])

@php
    $downloadClass = 'flex min-h-12 w-full items-center justify-center gap-2.5 rounded-[10px] border border-site-red/25 bg-site-red/8 px-4 font-bold text-site-red hover:bg-site-red/15 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red';
    $downloadLabel = __('website.publications.download_title', ['title' => $item->title]);
    $dialogId = 'library-download-'.$item->id;
@endphp

<article class="flex h-full min-w-0 flex-col gap-5 rounded-2xl border border-site-border bg-white p-4 sm:p-6">
    <div class="flex min-w-0 items-center gap-4 sm:gap-6">
        @if ($item->cover_path)
            <div class="relative grid aspect-[3/4] w-24 shrink-0 place-items-center sm:w-30">
                <x-site.cover-backing class="top-[3.5%] left-1/2 h-[96.5%] -translate-x-1/2" />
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

    <div class="mt-auto">
        @if ($item->downloadablePath() !== null)
            <a href="{{ PublicUrl::route('legal-library.download', ['slug' => $item->slug]) }}"
                aria-label="{{ $downloadLabel }}" class="{{ $downloadClass }}">
                {{ __('website.publications.download') }}
                <x-site.icon name="icons/download" class="size-6 text-[#b52630]" />
            </a>
        @else
            <div x-data>
                <button type="button" class="{{ $downloadClass }} cursor-pointer" aria-label="{{ $downloadLabel }}"
                    aria-haspopup="dialog" aria-controls="{{ $dialogId }}" x-on:click="$refs.download.showModal()">
                    {{ __('website.publications.download') }}
                    <x-site.icon name="icons/download" class="size-6 text-[#b52630]" />
                </button>
                <dialog id="{{ $dialogId }}" x-ref="download" aria-labelledby="{{ $dialogId }}-title"
                    aria-describedby="{{ $dialogId }}-message"
                    class="m-auto w-[calc(100%-2rem)] max-w-[536px] rounded-2xl border border-site-border bg-white p-6 text-site-night backdrop:bg-black/40">
                    <h4 id="{{ $dialogId }}-title" class="text-2xl font-bold wrap-break-word">{{ $item->title }}</h4>
                    <p id="{{ $dialogId }}-message" class="mt-3 text-site-muted">{{ __('website.library.download_unavailable') }}</p>
                    <form method="dialog" class="mt-3">
                        <button autofocus class="min-h-12 w-full cursor-pointer rounded-[10px] bg-site-night px-4 font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
                            {{ __('website.library.close') }}
                        </button>
                    </form>
                </dialog>
            </div>
        @endif
    </div>
</article>
