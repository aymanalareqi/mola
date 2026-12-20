@use(App\Support\PublicUrl)
@props(['active'])

<nav aria-label="{{ __('website.gazette.sections') }}" class="self-start rounded-xl border border-site-border bg-site-paper px-3.5 py-4">
    <p class="mb-4 text-lg font-semibold text-[#a3a8ae]">{{ __('website.gazette.sections') }}</p>
    <ul class="grid gap-2">
        @foreach (['about' => 'gazette.about', 'archive' => 'gazette.index'] as $section => $route)
            <li>
                <a href="{{ PublicUrl::route($route) }}" @if ($active === $section) aria-current="page" @endif
                    @class([
                        'flex min-h-[42px] items-center gap-2.5 rounded-lg px-2.5 py-2 leading-relaxed focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red',
                        'bg-[#b52630] font-semibold text-white' => $active === $section,
                        'font-medium text-site-muted hover:bg-site-border/50' => $active !== $section,
                    ])>
                    <img src="{{ asset('images/mola/site/gazette/section-'.$section.'.svg') }}" alt="" width="20" height="20"
                        @class(['shrink-0', 'brightness-0 invert' => $active === $section, 'brightness-0 opacity-60' => $active !== $section])>
                    {{ __('website.gazette.'.$section) }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
