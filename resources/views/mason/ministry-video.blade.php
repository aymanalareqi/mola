@if ($embedUrl)
    @if ($publicPage && $image)
        <div x-data="{ playing: false }" class="relative isolate mx-auto aspect-video min-h-[200px] w-full max-w-[990px] overflow-hidden rounded-2xl bg-site-night">
            <button type="button" x-show="!playing" x-on:click="playing = true; $nextTick(() => $refs.player.focus())"
                aria-label="{{ __('website.ministry.play_video', ['title' => $title]) }}"
                class="absolute inset-0 grid size-full cursor-pointer place-items-center focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-white">
                <img src="{{ $image }}" alt="" loading="lazy" class="absolute inset-0 -z-10 size-full object-cover object-top brightness-60">
                <span aria-hidden="true" class="grid size-13 place-items-center rounded-full border-2 border-white text-white">
                    <span class="ml-1 border-y-[8px] border-l-[13px] border-y-transparent border-l-current"></span>
                </span>
            </button>

            <template x-if="playing">
                <iframe x-ref="player" src="{{ $embedUrl }}&amp;autoplay=1" title="{{ $title }}" allow="autoplay; fullscreen" allowfullscreen
                    referrerpolicy="strict-origin-when-cross-origin" class="absolute inset-0 size-full"></iframe>
            </template>
        </div>
    @else
        <iframe src="{{ $embedUrl }}" title="{{ $title }}" loading="lazy" allowfullscreen
            referrerpolicy="strict-origin-when-cross-origin"
            class="mx-auto block aspect-video min-h-[200px] w-full max-w-[990px] rounded-2xl bg-site-night"></iframe>
    @endif
@elseif ($videoSource === 'upload' && $video)
    <video aria-label="{{ $title }}" controls playsinline preload="none" src="{{ $video }}" @if ($image) poster="{{ $image }}" @endif class="mx-auto aspect-video w-full max-w-[990px] rounded-2xl bg-site-night"></video>
@elseif ($image)
    <img src="{{ $image }}" alt="{{ $title }}" loading="lazy" class="mx-auto aspect-video w-full max-w-[990px] rounded-2xl object-cover object-top">
@endif
