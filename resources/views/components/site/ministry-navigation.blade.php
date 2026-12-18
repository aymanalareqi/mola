@props(['iconPaths'])

@use(App\Enums\MinistryPage)
@use(App\Support\PublicUrl)
@use(Illuminate\Support\Facades\Route)
@use(Illuminate\Support\Facades\Storage)

@php
    $isMandates = request()->routeIs('ministry.mandates', 'ministry.localized.mandates');
@endphp

<nav @class(['min-w-0 rounded-xl border border-site-border px-3.5 py-4', 'bg-white' => ! $isMandates, 'bg-site-paper' => $isMandates]) aria-label="{{ __('website.ministry.sections') }}">
    <p class="mb-4 text-lg font-semibold text-[#747b84]">{{ __('website.ministry.sections') }}</p>
    <ul class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-1">
        @foreach (MinistryPage::cases() as $page)
            @php
                $name = $page->routeSuffix();
                $route = 'ministry.'.$name;
                $available = Route::has($route);
                $current = request()->routeIs($route, 'ministry.localized.'.$name);
                $tag = $available ? 'a' : 'span';
                $iconPath = $iconPaths[$page->value] ?? null;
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
                    @if ($iconPath)
                        <img src="{{ Storage::url($iconPath) }}" alt="" width="20" height="20"
                            @class(['size-5 shrink-0 object-contain', 'brightness-0 invert' => $current])>
                    @endif
                    {{ $page->getLabel() }}
                </{{ $tag }}>
            </li>
        @endforeach
    </ul>
</nav>
