@props(['links', 'currentRoute', 'mobile' => false])

<ul @class([
    'grid text-base leading-snug whitespace-normal wrap-anywhere',
    'my-1 gap-1 border-s border-site-border ps-2 ms-3' => $mobile,
    'max-h-[calc(100dvh-9rem)] overflow-y-auto overscroll-contain w-max min-w-[196px] max-w-[260px] rounded-xl border border-site-night/10 bg-white p-1.5 shadow-[0_6px_20px_rgba(23,25,29,0.09)]' => ! $mobile,
])>
    @foreach ($links as $link)
        <li>
            <a href="{{ $link['url'] }}" @if ($link['new_tab']) target="_blank" rel="noopener noreferrer" @endif @if ($currentRoute === $link['route']) aria-current="page" @endif
                @class([
                    'flex h-full items-center rounded-lg px-3 py-2 hover:bg-site-red/5 hover:text-site-red focus-visible:bg-site-red/5 focus-visible:text-site-red focus-visible:outline-2 focus-visible:outline-site-red motion-safe:transition-colors',
                    'min-h-11' => $mobile,
                    'min-h-10 text-[15px]' => ! $mobile,
                    'bg-site-red/10 font-semibold text-site-red' => $currentRoute === $link['route'],
                ])>{{ $link['label'] }}</a>
        </li>
    @endforeach
</ul>
