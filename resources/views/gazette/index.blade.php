@use(App\Support\PublicUrl)
@use(Illuminate\Support\Facades\Date)

<x-site.layout :seo-record="(is_string($selectedIssue) ? $issues->first() : null)" :title="__('website.gazette.archive')">
    <div class="site-container pt-9 pb-[72px]">
        <x-site.page-heading class="site-page-heading--gazette">
            {{ __('website.navigation.official_gazette') }}
            <x-slot:description>{{ __('website.gazette.intro') }}</x-slot:description>
        </x-site.page-heading>

        <div class="mt-8 grid gap-[30px] lg:grid-cols-[264px_minmax(0,1fr)]">
            <x-site.gazette.sections active="archive" />

            <section class="min-w-0" aria-labelledby="gazette-archive-title">
                <div class="rounded-2xl border border-site-border p-4 sm:p-[35px]">
                    <h2 id="gazette-archive-title" class="mb-6 flex min-h-9 items-center gap-2.5 text-2xl font-bold text-site-night">
                        <span class="h-7 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                        {{ __('website.gazette.archive') }}
                    </h2>
                    <form action="{{ PublicUrl::route('gazette.index') }}" method="get" role="search" class="grid gap-4 border-t border-site-border pt-4 sm:grid-cols-2 xl:grid-cols-[repeat(3,minmax(0,1fr))_112px]">
                        <label for="gazette-search" class="sr-only">{{ __('website.gazette.search') }}</label>
                        <input id="gazette-search" name="q" type="search" value="{{ $search }}" maxlength="100" placeholder="{{ __('website.gazette.search') }}" class="min-h-[50px] w-full min-w-0 rounded-[9px] border border-site-border px-4 focus-visible:outline-2 focus-visible:outline-site-red">
                        <div class="relative min-w-0">
                            <label for="gazette-year" class="sr-only">{{ __('website.gazette.year') }}</label>
                            <select id="gazette-year" name="year" class="min-h-[50px] w-full appearance-none rounded-[9px] border border-site-border bg-white ps-4 pe-10 focus-visible:outline-2 focus-visible:outline-site-red">
                                <option value="">{{ __('website.gazette.year') }}</option>
                                @foreach ($years as $option)
                                    <option value="{{ $option }}" @selected($option === $year)>{{ $option }}</option>
                                @endforeach
                            </select>
                            <x-site.icon name="icons/chevron-down" class="size-6 text-site-muted pointer-events-none absolute end-4 top-1/2 -translate-y-1/2" />
                        </div>
                        <div class="relative min-w-0">
                            <label for="gazette-month" class="sr-only">{{ __('website.gazette.month') }}</label>
                            <select id="gazette-month" name="month" class="min-h-[50px] w-full appearance-none rounded-[9px] border border-site-border bg-white ps-4 pe-10 focus-visible:outline-2 focus-visible:outline-site-red">
                                <option value="">{{ __('website.gazette.month') }}</option>
                                @for ($option = 1; $option <= 12; $option++)
                                    <option value="{{ $option }}" @selected($option === $month)>{{ Date::create(2000, $option, 1)->translatedFormat('F') }}</option>
                                @endfor
                            </select>
                            <x-site.icon name="icons/chevron-down" class="size-6 text-site-muted pointer-events-none absolute end-4 top-1/2 -translate-y-1/2" />
                        </div>
                        <button class="min-h-[50px] rounded-[10px] bg-site-red px-4 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red">{{ __('website.news.search_button') }}</button>
                    </form>
                </div>

                @if ($issues->isNotEmpty())
                    <ul class="mt-4 grid gap-4">
                        @foreach ($issues as $issue)
                            <li data-card-reveal class="min-w-0">
                                <x-site.gazette-issue-card :$issue :$methods :open="$openPurchase === $issue->slug"
                                    :show-details="$selectedIssue === $issue->slug || $search !== ''" />
                            </li>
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
    </div>
    @if ($receipt = session('gazette_purchase_receipt'))
        <x-site.gazette.purchase-receipt :$receipt />
    @endif
</x-site.layout>
