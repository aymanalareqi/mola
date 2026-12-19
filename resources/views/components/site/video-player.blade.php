@props(['title', 'poster' => null, 'embedUrl' => null, 'streamUrl' => null, 'playLabel' => __('website.videos.play')])

<div x-data="{ playing: false }" {{ $attributes->class('relative overflow-hidden rounded-2xl bg-site-night') }}>
    @if ($embedUrl)
        @if ($poster)
            <img x-show="!playing" src="{{ $poster }}" alt="" loading="lazy" class="size-full object-cover brightness-[.60]">
        @endif
        <template x-if="playing">
            <iframe src="{{ $embedUrl.'&autoplay=1' }}" title="{{ $title }}" class="size-full"
                allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
        </template>
    @elseif ($streamUrl)
        <video x-ref="video" @play="playing = true" aria-label="{{ $title }}" controls playsinline preload="none"
            @if ($poster) poster="{{ $poster }}" @endif src="{{ $streamUrl }}" class="size-full">
            {{ __('website.videos.unavailable') }}
        </video>
    @endif

    <button type="button" x-show="!playing" @click="{{ $embedUrl ? 'playing = true' : '$refs.video.play()' }}"
        aria-label="{{ $playLabel }}"
        class="absolute inset-0 m-auto grid size-14 place-items-center rounded-full bg-black/40 hover:bg-black/65 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:size-[68px]">
        <img src="{{ asset('images/mola/site/media/play.svg') }}" alt="">
    </button>
</div>
