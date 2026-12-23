@props(['total'])

<div {{ $attributes->class('mx-auto flex w-fit items-center gap-3 rounded-lg bg-site-paper px-3 py-1 sm:gap-5') }}>
    <button type="button" @click="step(-1)" aria-disabled="true" :aria-disabled="String(current === 0)"
        aria-label="{{ __('website.photos.previous') }}"
        class="grid size-11 place-items-center rounded hover:bg-white focus-visible:outline-2 focus-visible:outline-site-red aria-disabled:opacity-35 aria-disabled:hover:bg-transparent">
        <x-site.icon name="icons/chevron-left" class="h-[15.75px] w-[8.50838px] text-[#687572] rtl:rotate-180" />
    </button>
    <span dir="ltr" class="flex items-center gap-3 whitespace-nowrap tabular-nums" aria-live="polite">
        <span x-text="current + 1">1</span>
        <span>/</span>
        <span>{{ $total }}</span>
    </span>
    <button type="button" @click="step(1)" :aria-disabled="String(current === slides.length - 1)"
        aria-label="{{ __('website.photos.next') }}"
        class="grid size-11 place-items-center rounded hover:bg-white focus-visible:outline-2 focus-visible:outline-site-red aria-disabled:opacity-35 aria-disabled:hover:bg-transparent">
        <x-site.icon name="icons/chevron-left" class="h-[15.75px] w-[8.50838px] text-[#b52630] ltr:rotate-180" />
    </button>
</div>
