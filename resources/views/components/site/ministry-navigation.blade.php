@props(['pages', 'currentPage'])

@use(Illuminate\Support\Facades\Storage)

@php
    $isMandates = request()->routeIs('ministry.mandates', 'ministry.localized.mandates');
@endphp

<nav @class(['min-w-0 rounded-xl border border-site-border px-3.5 py-4', 'bg-white' => ! $isMandates, 'bg-site-paper' => $isMandates]) aria-label="{{ __('website.ministry.sections') }}">
    <p class="mb-4 text-lg font-semibold text-[#747b84]">{{ __('website.ministry.sections') }}</p>
    <ul class="relative -m-1 grid max-h-[min(22rem,45dvh)] grid-cols-1 gap-2 overflow-y-auto p-1 sm:grid-cols-2 lg:max-h-[max(22rem,70dvh)] lg:grid-cols-1"
        x-data x-init="$nextTick(() => {
            const active = $el.querySelector('[aria-current=page]')
            if (active) $el.scrollTop = active.offsetTop - ($el.clientHeight - active.offsetHeight) / 2
        })">
        @foreach ($pages as $page)
            @php($current = $page->is($currentPage))
            <li class="min-w-0">
                <a href="{{ $page->publicUrl() }}"
                    @if ($current) aria-current="page" @endif
                    @class([
                        'flex min-h-[42px] items-center gap-2.5 rounded-lg px-2.5 py-2 text-base leading-[1.65] wrap-break-word',
                        'bg-[#b52630] font-semibold text-white' => $current,
                        'font-medium text-site-muted' => ! $current,
                        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red',
                        'hover:bg-site-paper hover:text-site-night' => ! $current,
                    ])
                >
                    @if ($page->icon_path)
                        <img src="{{ Storage::url($page->icon_path) }}" alt="" width="20" height="20"
                            @class(['size-5 shrink-0 object-contain', 'brightness-0 invert' => $current])>
                    @endif
                    <span class="min-w-0 wrap-anywhere">{{ $page->title }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</nav>
