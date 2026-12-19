@use(App\Support\PublicUrl)
@props(['section'])

<nav aria-labelledby="media-sections" class="rounded-xl border border-site-border bg-site-paper px-3.5 py-4">
    <h2 id="media-sections" class="mb-4 text-lg font-semibold text-site-muted">{{ __('website.media.sections') }}</h2>
    <ul class="grid grid-cols-2 gap-2 lg:grid-cols-1">
        @foreach (['news', 'events', 'photos', 'videos', 'press-releases', 'awareness'] as $destination)
            <li>
                <a href="{{ PublicUrl::route($destination.'.index') }}" @if ($section === $destination) aria-current="page" @endif
                    @class([
                        'flex min-h-11 items-center gap-2.5 rounded-lg px-2.5 py-2 font-medium leading-[1.65] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red lg:min-h-[42px]',
                        'bg-site-red font-semibold text-white' => $section === $destination,
                        'text-site-muted hover:bg-site-red/10 hover:text-site-red' => $section !== $destination,
                    ])>
                    @if ($destination === 'awareness')
                        <x-heroicon-o-light-bulb class="size-5 shrink-0" aria-hidden="true" />
                    @else
                        <img src="{{ asset('images/mola/site/media/'.$destination.($section === $destination ? '-active.svg' : '-inactive.svg')) }}" alt="" class="shrink-0">
                    @endif
                    {{ __($destination === 'videos' ? 'website.media.videos' : 'website.'.$destination.'.title') }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
