@use(App\Support\PublicUrl)
@use(Illuminate\Support\Facades\Storage)

<x-site.media-index :section="$section" :entries="$articles" :search="$search">
    <x-slot:filters>
        <form action="{{ PublicUrl::route($section.'.index') }}" method="get" class="flex gap-3 border-t border-site-border pt-4 sm:gap-4" role="search">
            <label for="media-search" class="sr-only">{{ __('website.'.$section.'.search') }}</label>
            <input id="media-search" name="q" type="search" value="{{ $search }}" maxlength="100"
                placeholder="{{ __('website.'.$section.'.search') }}"
                class="min-h-[50px] min-w-0 flex-1 rounded-[9px] border border-site-border px-4 py-2.5 focus-visible:outline-2 focus-visible:outline-site-red">
            <button type="submit" class="min-h-[50px] shrink-0 rounded-[10px] bg-site-red px-4 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red sm:min-w-28">
                {{ __('website.news.search_button') }}
            </button>
        </form>
    </x-slot:filters>

    @if ($section === 'press-releases')
        <ul class="mt-4 grid gap-3">
            @foreach ($articles as $article)
                <li data-card-reveal><x-site.press-card :article="$article" /></li>
            @endforeach
        </ul>
    @else
        <ul class="mt-4 grid gap-x-6 gap-y-4 sm:grid-cols-2">
            @foreach ($articles as $article)
                <li data-card-reveal class="min-w-0">
                    <a href="{{ $article->publicUrl() }}" class="group block h-full overflow-hidden rounded-2xl bg-white shadow-[0_4px_4px_#c0c0c040] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red">
                        <img src="{{ Storage::url($article->cover_path) }}" loading="lazy" alt="" class="aspect-[1.94] w-full object-cover brightness-80">
                        <div class="grid gap-2.5 p-4">
                            @if ($date = $article->displayDate())
                                <time datetime="{{ $date->toDateString() }}" class="text-sm leading-[22px] font-medium text-site-red">{{ $date->translatedFormat('l · Y/m/d') }}</time>
                            @endif
                            <h3 class="text-xl leading-8 font-bold wrap-break-word text-site-night group-hover:underline">{{ $article->title }}</h3>
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</x-site.media-index>
