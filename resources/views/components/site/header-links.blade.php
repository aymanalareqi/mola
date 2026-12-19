@use(App\Support\PublicUrl)
@props(['links', 'currentRoute', 'mobile' => false])

<ul @class([
    'grid gap-1 text-base leading-snug whitespace-normal',
    'my-1 border-s border-site-border ps-2 ms-3' => $mobile,
    'rounded-xl border border-site-border bg-white p-2 shadow-lg' => ! $mobile,
])>
    @foreach ($links as $route => $label)
        <li>
            <a href="{{ PublicUrl::route($route) }}" @if ($currentRoute === $route) aria-current="page" @endif
                @class([
                    'flex min-h-11 items-center rounded-lg px-3 py-2 hover:bg-site-red/10 hover:text-site-red focus-visible:outline-2 focus-visible:outline-site-red',
                    'bg-site-red/10 font-semibold text-site-red' => $currentRoute === $route,
                ])>{{ __($label) }}</a>
        </li>
    @endforeach
</ul>
