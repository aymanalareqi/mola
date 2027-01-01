@use(App\Support\PublicUrl)
@use(Illuminate\Support\Facades\Storage)

@php
    $disk = Storage::disk('uploads');
    $slides = $album->photos->map(fn ($photo) => [
        'url' => $disk->url($photo->image_path),
        'alt' => $photo->alt_text ?: $album->title,
        'caption' => $photo->caption,
    ])->values();

    if ($slides->isEmpty()) {
        $slides = collect([['url' => $disk->url($album->cover_path), 'alt' => $album->title, 'caption' => null]]);
    }
@endphp

<x-site.layout :seo-record="$album" :title="$album->title">
    <div class="site-container py-6 sm:py-9">
        <x-site.gallery-heading section="photos" :title="$album->title" />

        <article class="mx-auto mt-6 max-w-[990px] sm:mt-8">
            <x-site.gallery-description :entry="$album" :url="PublicUrl::route('photos.show', ['slug' => $album->slug])">
                <x-site.photo-viewer :slides="$slides->all()">
                    <button type="button" @click="openPhoto($event, current)" aria-haspopup="dialog"
                        @if ($slides->count() > 1)
                            @touchstart.passive="startSwipe($event)" @touchend="finishSwipe($event)" @touchcancel="touchStart = null"
                        @endif
                        aria-label="{{ __('website.photos.enlarge') }}"
                        class="block w-full cursor-zoom-in touch-pan-y overflow-hidden rounded-2xl focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red">
                        <img src="{{ $slides[0]['url'] }}" alt="{{ $slides[0]['alt'] }}"
                            :src="slides[current].url" :alt="slides[current].alt" fetchpriority="high"
                            class="aspect-[1.75] w-full object-cover object-top brightness-80">
                    </button>

                    @if ($slides->contains(fn (array $slide): bool => filled($slide['caption'])))
                        <p class="mt-2 text-sm text-site-muted" x-text="slides[current].caption || ''">{{ $slides[0]['caption'] }}</p>
                    @endif

                    @if ($slides->count() > 1)
                        <div x-ref="thumbnails" class="mt-2 overflow-x-auto overscroll-x-contain" role="group" aria-label="{{ __('website.photos.thumbnails') }}">
                            <div class="ms-auto flex w-max gap-2 p-1">
                                @foreach ($slides as $index => $slide)
                                    <button type="button" data-photo-index="{{ $index }}" @click="select({{ $index }})"
                                        aria-pressed="{{ $index === 0 ? 'true' : 'false' }}" :aria-pressed="current === {{ $index }}"
                                        aria-label="{{ __('website.photos.image') }} {{ $index + 1 }}"
                                        class="group size-16 shrink-0 overflow-hidden rounded-lg border-2 border-transparent hover:border-site-border focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red aria-pressed:border-site-red aria-pressed:hover:border-site-red sm:size-[90px]">
                                        <img src="{{ $slide['url'] }}" alt="" loading="lazy" decoding="async"
                                            class="size-full object-cover grayscale group-hover:grayscale-0 group-aria-pressed:grayscale-0">
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        <x-site.photo-navigation :total="$slides->count()" class="mt-4" />
                    @endif
                </x-site.photo-viewer>
            </x-site.gallery-description>
        </article>
    </div>
</x-site.layout>
