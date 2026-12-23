@use(App\Support\PublicUrl)

<x-site.layout :title="__('website.navigation.legal_library')">
    <div class="site-container py-6 sm:py-9">
        <x-site.page-heading class="site-page-heading--ministry">
            {{ __('website.navigation.legal_library') }}
            <x-slot:description>{{ __('website.library.intro') }}</x-slot:description>
        </x-site.page-heading>

        <section class="mt-6 sm:mt-8" aria-labelledby="legal-library-results">
            <div class="rounded-2xl border border-site-border bg-white p-4">
                <h2 id="legal-library-results" class="mb-4 text-lg font-semibold text-site-night">{{ __('website.library.search_heading') }}</h2>
                <form action="{{ PublicUrl::route('legal-library.index') }}" method="get" role="search"
                    class="grid gap-3 sm:grid-cols-2 xl:grid-cols-[minmax(0,1.8fr)_repeat(3,minmax(0,1fr))_auto]">
                    <div class="min-w-0 sm:col-span-2 xl:col-span-1">
                        <label for="library-search" class="sr-only">{{ __('website.library.search') }}</label>
                        <input id="library-search" name="q" type="search" value="{{ $search }}" maxlength="100"
                            placeholder="{{ __('website.library.search') }}"
                            class="min-h-12 w-full min-w-0 rounded-lg border border-site-border px-4 text-sm focus-visible:outline-2 focus-visible:outline-site-red">
                    </div>
                    <x-site.library-filter name="category" :label="__('website.library.category')" :options="$categoryOptions"
                        :selected="$categoryKey" :description="__('website.library.choose_category')" />
                    <x-site.library-filter name="organization" :label="__('website.library.organization')" :options="$organizationOptions" :selected="$organization" />
                    <x-site.library-filter name="year" :label="__('website.library.year')" :options="$yearOptions" :selected="$year"
                        :description="__('website.library.choose_year')" />
                    <button type="submit" class="min-h-12 rounded-lg bg-site-red px-8 font-bold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
                        {{ __('website.news.search_button') }}
                    </button>
                </form>
            </div>

            @if ($items->isEmpty())
                <p class="mt-4 rounded-xl border border-site-border px-5 py-8 text-center text-site-muted">
                    {{ __($search !== '' || $categoryKey || $organization || $year ? 'website.library.no_results' : 'website.library.empty') }}
                </p>
            @else
                <ul class="mt-4 grid gap-4 lg:grid-cols-2">
                    @foreach ($items as $item)
                        <li data-card-reveal class="min-w-0"><x-site.library-card :item="$item" /></li>
                    @endforeach
                </ul>
            @endif

            @if ($items->hasPages())
                <div class="mt-4 flex justify-end">
                    {{ $items->onEachSide(1)->links('components.site.pagination', ['paginationLabel' => __('website.library.pagination')]) }}
                </div>
            @endif
        </section>
    </div>
</x-site.layout>
