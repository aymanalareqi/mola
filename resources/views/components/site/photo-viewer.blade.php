@props(['slides', 'label' => __('website.photos.viewer')])

<div x-data="{
    slides: @js($slides),
    current: 0,
    opener: null,
    touchStart: null,
    get rtl() { return this.$el.closest('[dir]').dir === 'rtl'; },
    select(index) {
        if (index < 0 || index >= this.slides.length || index === this.current) return;

        this.current = index;

        const strip = this.$refs.thumbnails;
        if (!strip) return;

        const bounds = strip.getBoundingClientRect();
        const thumbnail = strip.firstElementChild.children[index].getBoundingClientRect();
        strip.scrollBy({ left: Math.min(0, thumbnail.left - bounds.left - 4) + Math.max(0, thumbnail.right - bounds.right + 4) });
    },
    openPhoto(event, index) {
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

        event.preventDefault();
        this.select(index);
        this.opener = event.currentTarget;
        this.$refs.viewer.showModal();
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
    @keydown.left="if ($refs.viewer.open || $refs.thumbnails) { $event.preventDefault(); step(rtl ? 1 : -1); }"
    @keydown.right="if ($refs.viewer.open || $refs.thumbnails) { $event.preventDefault(); step(rtl ? -1 : 1); }"
    role="group" aria-label="{{ $label }}">
    {{ $slot }}

    <dialog x-ref="viewer" @click.self="$refs.viewer.close()" @close="opener?.focus({ preventScroll: true })" aria-label="{{ $label }}"
        class="fixed inset-0 m-auto w-[min(820px,calc(100%-2rem))] max-w-none overflow-y-auto bg-transparent backdrop:bg-black/65">
        <div class="mx-auto w-fit max-w-full">
            <button type="button" autofocus @click="$refs.viewer.close()" aria-label="{{ __('website.photos.close') }}"
                class="mb-2 grid size-11 place-items-center rounded-full bg-white focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-site-red">
                <x-site.icon name="icons/gallery-close" class="size-6 text-[#070707]" />
            </button>
            <img :src="slides[current].url" :alt="slides[current].alt"
                @if (count($slides) > 1)
                    @touchstart.passive="startSwipe($event)" @touchend="finishSwipe($event)" @touchcancel="touchStart = null"
                @endif
                class="block max-h-[min(560px,calc(100dvh-10rem))] w-auto max-w-full touch-pan-y rounded-xl object-contain">
        </div>
        @if (count($slides) > 1)
            <x-site.photo-navigation :total="count($slides)" class="mt-2" />
        @endif
    </dialog>
</div>
