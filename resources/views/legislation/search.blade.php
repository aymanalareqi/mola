@use(App\Support\PublicUrl)

<form action="{{ PublicUrl::route('legislation.index') }}" method="get" role="search" class="flex gap-3 print:hidden">
    <label class="flex min-w-0 flex-1">
        <span class="sr-only">{{ __('website.legislation.search') }}</span>
        <input type="search" name="q" maxlength="100" value="{{ $search }}"
            placeholder="{{ __('website.legislation.search') }}"
            class="h-12 w-full min-w-0 rounded-lg border border-site-border px-3.5 text-sm focus-visible:outline-2 focus-visible:outline-site-red">
    </label>
    <button type="submit" class="h-12 rounded-lg bg-site-red px-5 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red sm:px-8">
        {{ __('website.news.search_button') }}
    </button>
</form>
