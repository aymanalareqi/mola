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

<x-site.layout :title="$album->title">
    <div class="site-container py-6 sm:py-9">
        <x-site.gallery-heading section="photos" :title="$album->title" />

        <article class="mx-auto mt-6 max-w-[990px] sm:mt-8">
            <div x-data="{
                slides: @js($slides->all()),
                current: 0,
                touchStart: null,
                get rtl() { return this.$el.closest('[dir]').dir === 'rtl'; },
                select(index) {
                    if (index < 0 || index >= this.slides.length || index === this.current) return;

                    this.current = index;

                    const strip = this.$refs.thumbnails;
                    const bounds = strip.getBoundingClientRect();
                    const thumbnail = strip.firstElementChild.children[index].getBoundingClientRect();
                    strip.scrollBy({ left: Math.min(0, thumbnail.left - bounds.left - 4) + Math.max(0, thumbnail.right - bounds.right + 4) });
                },
                step(amount) { this.select(this.current + amount); },
                startSwipe(event) {
                    const touch = event.touches[0];
                    this.touchStart = event.touches.length === 1 ? [touch.clientX, touch.clientY] : null;
                },
                finishSwipe(event) {
                    if (!this.touchStart) return;

                    const [startX, startY] = this.touchStart;
                    this.touchStart = null;
                    const touch = event.changedTouches[0];
                    const horizontal = touch.clientX - startX;
                    const vertical = touch.clientY - startY;

                    if (Math.abs(horizontal) < 40 || Math.abs(horizontal) <= Math.abs(vertical)) return;

                    if (event.cancelable) event.preventDefault();
                    this.step(Math.sign(horizontal) * (this.rtl ? 1 : -1));
                }
            }"
                @keydown.left.prevent="step(rtl ? 1 : -1)"
                @keydown.right.prevent="step(rtl ? -1 : 1)"
                role="group" aria-label="{{ __('website.photos.viewer') }}">
                <button type="button" @click="$refs.viewer.showModal()" aria-haspopup="dialog"
                    @if ($slides->count() > 1)
                        @touchstart.passive="startSwipe($event)" @touchend="finishSwipe($event)" @touchcancel="touchStart = null"
                    @endif
                    aria-label="{{ __('website.photos.enlarge') }}"
                    class="block w-full cursor-zoom-in touch-pan-y overflow-hidden rounded-2xl focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red">
                    <img src="{{ $slides[0]['url'] }}" alt="{{ $slides[0]['alt'] }}"
                        :src="slides[current].url" :alt="slides[current].alt" fetchpriority="high"
                        class="aspect-[1.75] w-full object-cover object-top brightness-80">
                </button>

                <dialog x-ref="viewer" @click.self="$refs.viewer.close()" aria-label="{{ __('website.photos.viewer') }}"
                    class="fixed inset-0 m-auto w-[min(820px,calc(100%-2rem))] max-w-none overflow-y-auto bg-transparent backdrop:bg-black/65">
                    <button type="button" autofocus @click="$refs.viewer.close()" aria-label="{{ __('website.photos.close') }}"
                        class="mb-2 grid size-11 place-items-center rounded-full bg-white focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-site-red">
                        <img src="{{ asset('images/mola/site/media/album-close.svg') }}" alt="">
                    </button>
                    <img :src="slides[current].url" :alt="slides[current].alt"
                        @if ($slides->count() > 1)
                            @touchstart.passive="startSwipe($event)" @touchend="finishSwipe($event)" @touchcancel="touchStart = null"
                        @endif
                        class="mx-auto block max-h-[min(560px,calc(100dvh-10rem))] w-auto max-w-full touch-pan-y rounded-xl object-contain">
                    @if ($slides->count() > 1)
                        <x-site.photo-navigation :total="$slides->count()" class="mt-2" />
                    @endif
                </dialog>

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
            </div>

            <x-site.gallery-description :entry="$album" :url="PublicUrl::route('photos.show', ['slug' => $album->slug])" />
        </article>
    </div>
</x-site.layout>
