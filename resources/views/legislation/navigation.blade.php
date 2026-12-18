@use(App\Support\PublicUrl)

@php
    $links = [
        ['constitution', 'constitution'],
        ['laws', 'laws'],
        ['regulations', 'regulations'],
        ['agreements', 'agreements'],
        ['treaties', 'mandates'],
        ['decisions', 'decisions'],
    ];
@endphp

<nav class="rounded-xl border border-site-border bg-site-paper px-3.5 py-4 print:hidden" aria-label="{{ __('website.ministry.sections') }}">
    <p class="mb-4 text-lg font-semibold text-[#747b84]">{{ __('website.ministry.sections') }}</p>
    <ul class="grid gap-2 sm:grid-cols-2 lg:grid-cols-1">
        @foreach ($links as [$key, $icon])
            <li>
                @if ($key === 'constitution')
                    <a href="{{ PublicUrl::route('legislation.index') }}" aria-current="page"
                        class="flex min-h-[42px] items-center gap-2.5 rounded-lg bg-[#b52630] px-2.5 py-2 font-semibold text-white focus-visible:outline-2 focus-visible:outline-site-red">
                        <img src="{{ asset('images/mola/site/legislation/'.$icon.'.svg') }}" alt="" class="shrink-0">
                        {{ __('website.legislation.'.$key) }}
                    </a>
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
