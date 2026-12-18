@use(App\Support\PublicUrl)

@php
    $links = [
        ['constitution', 'constitution', 'legislation.index', 'legislation.index', 'legislation.localized.index'],
        ['laws', 'laws', 'legislation.laws.index', 'legislation.laws.*'],
        ['regulations', 'regulations', 'legislation.regulations.index', 'legislation.regulations.*'],
        ['agreements', 'agreements', 'legislation.agreements.index', 'legislation.agreements.*'],
        ['treaties', 'mandates', null],
        ['decisions', 'decisions', null],
    ];
@endphp

<nav class="rounded-xl border border-site-border bg-site-paper px-3.5 py-4 print:hidden" aria-label="{{ __('website.ministry.sections') }}">
    <p class="mb-4 text-lg font-semibold text-[#747b84]">{{ __('website.ministry.sections') }}</p>
    <ul class="grid gap-2 sm:grid-cols-2 lg:grid-cols-1">
        @foreach ($links as $link)
            @php([$key, $icon, $route] = $link)
            <li>
                @if ($route)
                    @php($active = request()->routeIs(...array_slice($link, 3)))
                    <a href="{{ PublicUrl::route($route) }}" @if ($active && ($key !== 'agreements' || ($category ?? null) === null)) aria-current="page" @endif
                        @class([
                            'flex min-h-[42px] items-center gap-2.5 rounded-lg px-2.5 py-2 focus-visible:outline-2 focus-visible:outline-site-red',
                            'bg-[#b52630] font-semibold text-white' => $active,
                            'font-medium text-site-muted hover:bg-site-border' => ! $active,
                        ])>
                        <img src="{{ asset('images/mola/site/legislation/'.$icon.'.svg') }}" alt=""
                            @class(['shrink-0', 'brightness-0 invert' => $key !== 'constitution' && $active, 'brightness-0 opacity-60' => $key === 'constitution' && ! $active])>
                        {{ __('website.legislation.'.$key) }}
                    </a>
                    @if ($key === 'agreements' && $active && $agreementCategories->isNotEmpty())
                        <ul class="mt-1 list-disc space-y-1 ps-9 pe-2 text-sm text-site-muted">
                            @foreach ($agreementCategories as $option)
                                <li>
                                    <a href="{{ PublicUrl::route($route, ['category' => (string) $option->id]) }}"
                                        @if ($category === $option->id) aria-current="page" @endif
                                        @class([
                                            'block rounded-sm py-1.5 hover:text-site-red focus-visible:outline-2 focus-visible:outline-site-red',
                                            'font-semibold text-site-red' => $category === $option->id,
                                        ])>
                                        {{ $option->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @else
                    <span class="flex min-h-[42px] items-center gap-2.5 rounded-lg px-2.5 py-2 font-medium text-site-muted">
                        <img src="{{ asset($key === 'treaties' ? 'images/mola/site/ministry/mandates.svg' : 'images/mola/site/legislation/'.$icon.'.svg') }}" alt="" class="shrink-0">
                        {{ __('website.legislation.'.$key) }}
                    </span>
                @endif
            </li>
        @endforeach
    </ul>
</nav>
