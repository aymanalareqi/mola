@use(App\Support\PublicUrl)
@use(Illuminate\Support\Facades\Storage)

@php($poster = Storage::disk('uploads')->url($video->thumbnail_path))

<x-site.layout :title="$video->title">
    <div class="site-container py-6 sm:py-9">
        <x-site.gallery-heading section="videos" :title="$video->title" />

        <article class="mx-auto mt-6 max-w-[990px] sm:mt-8">
            <div x-data="{ playing: false }" class="relative overflow-hidden rounded-2xl bg-site-night">
                @if ($embedUrl)
                    <img x-show="!playing" src="{{ $poster }}" alt="" fetchpriority="high" class="aspect-[1.75] w-full object-cover brightness-[.60]">
                    <template x-if="playing">
                        <iframe src="{{ $embedUrl.'&autoplay=1' }}" title="{{ $video->title }}" class="aspect-[1.75] w-full"
                            allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
                    </template>
                @elseif ($hasUpload)
                    <video x-ref="video" @play="playing = true" controls playsinline preload="none" poster="{{ $poster }}"
                        src="{{ PublicUrl::route('videos.stream', ['slug' => $video->slug]) }}" class="aspect-[1.75] w-full">
                        {{ __('website.videos.unavailable') }}
                    </video>
                @else
                    <img src="{{ $poster }}" alt="" class="aspect-[1.75] w-full object-cover">
                @endif

                @if ($embedUrl || $hasUpload)
                    <button type="button" x-show="!playing" @click="{{ $embedUrl ? 'playing = true' : '$refs.video.play()' }}"
                        aria-label="{{ __('website.videos.play') }}"
                        class="absolute start-1/2 top-1/2 grid size-[68px] ltr:-translate-x-1/2 rtl:translate-x-1/2 -translate-y-1/2 place-items-center rounded-full bg-black/40 hover:bg-black/65 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        <img src="{{ asset('images/mola/site/media/play.svg') }}" alt="">
                    </button>
                @endif
            </div>
            @if (! $embedUrl && ! $hasUpload)
                <p class="mt-3 text-site-muted">{{ __('website.videos.unavailable') }}</p>
            @endif

            <x-site.gallery-description :entry="$video" :url="PublicUrl::route('videos.show', ['slug' => $video->slug])" />
        </article>
    </div>
</x-site.layout>
