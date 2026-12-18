@use(App\Support\PublicUrl)
@props(['section'])

<nav aria-labelledby="media-sections" class="rounded-xl border border-site-border bg-site-paper p-3.5">
    <h2 id="media-sections" class="mb-3 px-2 font-bold text-site-muted">{{ __('website.media.sections') }}</h2>
    <ul class="grid gap-2 sm:grid-cols-2 lg:grid-cols-1">
        @foreach (['news', 'events'] as $destination)
            <li>
                <a href="{{ PublicUrl::route($destination.'.index') }}" @if ($section === $destination) aria-current="page" @endif
                    @class([
                        'flex min-h-11 items-center gap-2.5 rounded-lg px-2.5 py-2 font-medium focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red',
                        'bg-site-red font-semibold text-white' => $section === $destination,
                        'text-site-muted hover:bg-site-red/10 hover:text-site-red' => $section !== $destination,
                    ])>
                    <img src="{{ asset('images/mola/site/media/'.$destination.($section === $destination ? '-active.svg' : '-inactive.svg')) }}" alt="" class="shrink-0">
                    {{ __('website.'.$destination.'.title') }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
