@props(['breadcrumb' => false])

<header {{ $attributes->class('site-page-heading relative isolate overflow-hidden rounded-xl border border-site-border px-5 py-6 sm:px-9 sm:py-7.5') }}>
    @if ($breadcrumb)
        <div class="mb-2.5 text-base text-site-muted">{{ $breadcrumb }}</div>
    @endif

    <div @class(['flex flex-col items-start gap-4 md:flex-row md:items-center md:justify-between' => isset($actions)])>
        <div class="min-w-0">
            <h1 class="text-3xl leading-snug font-bold wrap-break-word text-site-night sm:text-[34px] sm:leading-[54px]">{{ $slot }}</h1>
            @isset($description)
                <div class="mt-2.5 leading-[22px] font-medium text-site-ink">{{ $description }}</div>
            @endisset
        </div>
        @isset($actions)
            <div class="w-full shrink-0 md:w-auto">{{ $actions }}</div>
        @endisset
    </div>
</header>
