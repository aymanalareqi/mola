<x-site.layout :title="__('website.search.results')" :search-term="$search" :search-scope="$scope">
    <div class="site-container py-6 sm:py-9 xl:pt-7">
        <x-site.page-heading class="site-page-heading--gazette grid items-center sm:min-h-[150px]">
            {{ __('website.search.results') }}
        </x-site.page-heading>

        @if ($results === null)
            <x-site.public-search-form :search="$search" :scope="$scope" class="mt-6 sm:mt-8" />
            <p class="mt-4 text-center text-site-muted">{{ __('website.search.empty_query') }}</p>
        @else
            <section class="mt-6 rounded-[10px] border border-[#e7e3de] bg-white p-4 sm:mt-8 sm:px-[23px] sm:py-6" aria-labelledby="search-count">
                <h2 id="search-count" class="border-b border-[#ece9e5] pb-4 text-base leading-6 wrap-break-word text-[#777a80]">
                    {{ trans_choice('website.search.results_for', $results->total(), ['query' => $search]) }}
                </h2>
                @if ($results->isEmpty())
                    <p class="py-8 text-center text-site-muted">{{ __('website.search.no_results') }}</p>
                @else
                    <ul class="mt-1.5 divide-y divide-[#ece9e5]">
                        @foreach ($results as $result)
                            <li data-card-reveal class="py-1.5 first:pt-0 last:pb-0">
                                <a href="{{ $result['url'] }}" class="group -mx-2 flex min-h-24 flex-col justify-center gap-1 rounded-lg px-2 py-3 wrap-break-word hover:bg-site-paper focus-visible:bg-site-paper focus-visible:outline-2 focus-visible:outline-site-red">
                                    <h3 class="text-xl leading-[30px] font-semibold text-[#b52630] group-hover:underline">{{ $result['title'] }}</h3>
                                    <p class="line-clamp-2 leading-6 text-[#666970]">{{ $result['summary'] ?: __('website.search.scopes.'.$result['scope']) }}</p>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
                @if ($results->hasPages())
                    <div class="mt-4 flex justify-end">
                        {{ $results->onEachSide(1)->links('components.site.pagination', ['paginationLabel' => __('website.search.results')]) }}
                    </div>
                @endif
            </section>
        @endif
    </div>
</x-site.layout>
