@props(['count', 'label', 'singlePreview' => false])

@php
    $arrowClass = 'absolute top-1/2 z-10 grid size-11 -translate-y-1/2 place-items-center rounded-full border border-white/25 bg-site-night/75 shadow-sm enabled:hover:bg-site-night focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-white disabled:opacity-50 [&.swiper-button-lock]:hidden';
    $arrowIcon = asset('images/mola/site/media/carousel-chevron.svg');
@endphp

<section class="mt-8 min-w-0" aria-label="{{ $label }}"
    @if ($count > 1) data-news-carousel @endif @if ($singlePreview) data-single-preview @endif>
    <div @class([
        'relative',
        'mx-auto max-w-[691px]' => $singlePreview,
        'max-w-[20rem]' => ! $singlePreview && $count === 1,
    ])>
        <div @class(['swiper' => $count > 1])>
            <ul @class(['swiper-wrapper' => $count > 1])>
                {{ $slot }}
            </ul>
        </div>

        @if ($count > 1)
            <button type="button" data-news-prev aria-label="{{ __('website.news.previous_attachment') }}"
                class="{{ $arrowClass }} start-2">
                <img src="{{ $arrowIcon }}" alt="" class="ltr:rotate-180">
            </button>
            <button type="button" data-news-next aria-label="{{ __('website.news.next_attachment') }}"
                class="{{ $arrowClass }} end-2">
                <img src="{{ $arrowIcon }}" alt="" class="rtl:rotate-180">
            </button>
        @endif
    </div>
</section>
