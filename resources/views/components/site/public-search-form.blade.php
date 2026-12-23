@use(App\Support\PublicUrl)
@props(['search' => '', 'scope' => 'all', 'home' => false])

<form action="{{ PublicUrl::route('search.index') }}" method="get" role="search"
    {{ $attributes->class('grid gap-4 rounded-[18px] bg-[#f2f1ee] p-4 sm:p-8') }}>
    <label for="public-search-query" class="text-xl leading-8 font-semibold text-site-night">
        {{ __('website.search.prompt') }}
    </label>

    <div class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_auto] lg:grid-cols-[minmax(0,939fr)_minmax(0,313fr)] lg:gap-6">
        <div class="relative min-w-0">
            <img src="{{ asset('images/mola/site/search/magnifier.svg') }}" alt=""
                class="pointer-events-none absolute start-3.25 top-1/2 -translate-y-1/2">
            <input type="search" id="public-search-query" name="q" value="{{ $search }}" required maxlength="100"
                placeholder="{{ __('website.search.placeholder') }}"
                class="min-h-14 w-full min-w-0 rounded-[10px] bg-white py-3 ps-10 pe-4 text-site-night placeholder:text-site-muted focus-visible:outline-2 focus-visible:outline-site-red">
        </div>

        <button type="submit" class="min-h-14 cursor-pointer rounded-[10px] bg-site-red px-5 py-3 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
            {{ __($home ? 'website.search.home_submit' : 'website.news.search_button') }}
        </button>
    </div>

    <x-site.search-scopes :scope="$scope" />
</form>
