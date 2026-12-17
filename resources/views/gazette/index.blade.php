@use(App\Support\PublicUrl)
@use(Illuminate\Support\Facades\Date)

<x-site.layout :title="__('website.gazette.archive')">
    <div class="site-container py-9">
        <x-site.page-heading>
            {{ __('website.navigation.official_gazette') }}
            <x-slot:description>{{ __('website.gazette.intro') }}</x-slot:description>
        </x-site.page-heading>

        <section class="mt-8" aria-labelledby="gazette-archive-title">
            <div class="rounded-2xl border border-site-border p-4 sm:p-8">
                <h2 id="gazette-archive-title" class="mb-6 flex items-center gap-2.5 text-2xl font-bold text-site-night">
                    <span class="h-7 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                    {{ __('website.gazette.archive') }}
                </h2>
                <form action="{{ PublicUrl::route('gazette.index') }}" method="get" role="search" class="grid gap-3 border-t border-site-border pt-4 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1fr_auto]">
                    <label for="gazette-search" class="sr-only">{{ __('website.gazette.search') }}</label>
                    <input id="gazette-search" name="q" type="search" value="{{ $search }}" maxlength="100" placeholder="{{ __('website.gazette.search') }}" class="min-h-12 w-full min-w-0 rounded-lg border border-site-border px-4 focus-visible:outline-2 focus-visible:outline-site-red">
                    <div class="relative min-w-0">
                        <label for="gazette-year" class="sr-only">{{ __('website.gazette.year') }}</label>
                        <select id="gazette-year" name="year" class="min-h-12 w-full appearance-none rounded-lg border border-site-border bg-white ps-4 pe-10 focus-visible:outline-2 focus-visible:outline-site-red">
                            <option value="">{{ __('website.gazette.year') }}</option>
                            @foreach ($years as $option)
                                <option value="{{ $option }}" @selected($option === $year)>{{ $option }}</option>
                            @endforeach
                        </select>
                        <img src="{{ asset('images/mola/site/gazette/chevron.svg') }}" alt="" class="pointer-events-none absolute end-4 top-1/2 -translate-y-1/2">
                    </div>
                    <div class="relative min-w-0">
                        <label for="gazette-month" class="sr-only">{{ __('website.gazette.month') }}</label>
                        <select id="gazette-month" name="month" class="min-h-12 w-full appearance-none rounded-lg border border-site-border bg-white ps-4 pe-10 focus-visible:outline-2 focus-visible:outline-site-red">
                            <option value="">{{ __('website.gazette.month') }}</option>
                            @for ($option = 1; $option <= 12; $option++)
                                <option value="{{ $option }}" @selected($option === $month)>{{ Date::create(2000, $option, 1)->translatedFormat('F') }}</option>
                            @endfor
                        </select>
                        <img src="{{ asset('images/mola/site/gazette/chevron.svg') }}" alt="" class="pointer-events-none absolute end-4 top-1/2 -translate-y-1/2">
                    </div>
                    <button class="min-h-12 rounded-lg bg-site-red px-9 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red">{{ __('website.news.search_button') }}</button>
                </form>
            </div>

            @if ($issues->isNotEmpty())
                <ul class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($issues as $issue)
                        <li class="min-w-0"><x-site.gazette-issue-card :issue="$issue" /></li>
                    @endforeach
                </ul>
            @else
                <p class="mt-6 text-site-muted">{{ __('website.gazette.empty') }}</p>
            @endif

            @if ($issues->hasPages())
                <div class="mt-6">{{ $issues->links() }}</div>
            @endif
        </section>
    </div>
</x-site.layout>
