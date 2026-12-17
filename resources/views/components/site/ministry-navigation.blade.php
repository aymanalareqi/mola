@use(App\Support\PublicUrl)
@use(Illuminate\Support\Facades\Route)

@php
    $pages = [
        ['index', 'website.navigation.ministry_overview', 'info'],
        ['message', 'website.navigation.minister_message', 'message'],
        ['biography', 'website.navigation.minister_biography', 'biography'],
        ['mandates', 'website.navigation.ministry_mandates', 'mandates'],
        ['organization', 'website.navigation.organizational_structure', 'organization'],
        ['departments', 'website.navigation.sectors_departments', 'departments'],
    ];
@endphp

<nav class="min-w-0 rounded-xl border border-site-border bg-white px-3.5 py-4" aria-label="{{ __('website.ministry.sections') }}">
    <p class="mb-4 text-lg font-semibold text-site-muted">{{ __('website.ministry.sections') }}</p>
    <ul class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-1">
        @foreach ($pages as [$name, $label, $icon])
            @php
                $route = 'ministry.'.$name;
                $available = Route::has($route);
                $current = request()->routeIs($route, 'ministry.localized.'.$name);
                $tag = $available ? 'a' : 'span';
            @endphp
            <li class="min-w-0">
                <{{ $tag }}
                    @if ($available) href="{{ PublicUrl::route($route) }}" @else aria-disabled="true" @endif
                    @if ($current) aria-current="page" @endif
                    @class([
                        'flex min-h-[42px] items-center gap-2.5 rounded-lg px-2.5 py-2 text-base leading-[1.65] wrap-break-word',
                        'bg-[#b52630] font-semibold text-white' => $current,
                        'font-medium text-site-muted' => ! $current,
                        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red' => $available,
                        'hover:bg-site-paper hover:text-site-night' => $available && ! $current,
                    ])
                >
                    <img src="{{ asset('images/mola/site/ministry/'.$icon.'.svg') }}" alt="" @class([
                        'shrink-0 brightness-0',
                        'invert' => $current,
                        'opacity-60' => ! $current,
                    ])>
                    {{ __($label) }}
                </{{ $tag }}>
            </li>
        @endforeach
    </ul>
</nav>
