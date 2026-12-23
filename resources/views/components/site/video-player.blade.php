@use(App\Support\YouTube)

@props(['title', 'poster' => null, 'embedUrl' => null, 'streamUrl' => null, 'playLabel' => __('website.videos.play')])

<div x-data="{ open: false, previewReady: false }" {{ $attributes->class('relative overflow-hidden rounded-2xl bg-site-night') }}>
    @if ($poster)
        <img src="{{ $poster }}" alt="" loading="lazy" class="size-full object-cover brightness-[.60]">
    @endif
    @if ($thumbnail = YouTube::thumbnailUrl($embedUrl))
        <img src="{{ $thumbnail }}" alt="" loading="lazy" referrerpolicy="no-referrer"
            x-init="previewReady = $el.complete && $el.naturalWidth > 0" @load="previewReady = true"
            :class="{ 'opacity-0': !previewReady }"
            class="pointer-events-none absolute inset-0 size-full object-cover brightness-[.60]">
    @elseif ($streamUrl)
        <video muted playsinline preload="metadata" aria-hidden="true"
            x-intersect.once="$el.src = @js($streamUrl.'#t=0.1')" @loadeddata="previewReady = true"
            :class="{ 'opacity-0': !previewReady }"
            class="pointer-events-none absolute inset-0 size-full object-cover brightness-[.60]"></video>
    @endif

    <button x-ref="trigger" type="button" aria-label="{{ $playLabel }}" aria-haspopup="dialog"
        @click="$refs.player.showModal(); open = true; $refs.video?.play().catch(() => {})"
        class="group absolute inset-0 grid place-items-center rounded-2xl focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-white">
        <span class="grid size-14 place-items-center rounded-full bg-black/40 group-hover:bg-black/65 sm:size-[68px]">
            <img src="{{ asset('images/mola/site/media/play.svg') }}" alt="">
        </span>
    </button>

    <dialog x-ref="player" aria-label="{{ $title }}" @click.self="$refs.player.close()"
        @close="$refs.video?.pause(); open = false; $refs.trigger.focus({ preventScroll: true })"
        class="fixed inset-0 m-auto w-[min(960px,calc(100%-2rem),calc((100dvh-6rem)*1.7778))] max-w-none overflow-y-auto bg-transparent backdrop:bg-black/65">
        <button type="button" autofocus @click="$refs.player.close()" aria-label="{{ __('website.videos.close') }}"
            class="mb-2 grid size-11 place-items-center rounded-full bg-white focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-site-red">
            <x-site.icon name="icons/gallery-close" class="size-6 text-[#070707]" />
        </button>
        @if ($embedUrl)
            <template x-if="open">
                <iframe src="{{ $embedUrl.'&autoplay=1' }}" title="{{ $title }}" class="aspect-video w-full rounded-2xl bg-site-night"
                    allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
            </template>
        @elseif ($streamUrl)
            <video x-ref="video" aria-label="{{ $title }}" controls playsinline preload="none"
                @if ($poster) poster="{{ $poster }}" @endif src="{{ $streamUrl }}" class="aspect-video w-full rounded-2xl bg-site-night">
                {{ __('website.videos.unavailable') }}
            </video>
        @endif
    </dialog>
</div>
