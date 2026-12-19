<x-site.layout :title="__('website.search.results')">
    <div class="site-container py-6 sm:py-9">
        <x-site.page-heading class="site-page-heading--ministry">
            {{ __('website.search.results') }}
        </x-site.page-heading>

        <x-site.public-search-form :search="$search" :scope="$scope" class="mt-6 sm:mt-8" />

        @if ($results === null || $results->isEmpty())
            <p class="mt-4 rounded-xl border border-site-border px-5 py-8 text-center text-site-muted">
                {{ __($results === null ? 'website.search.empty_query' : 'website.search.no_results') }}
            </p>
        @else
            <p class="mt-6 wrap-break-word font-medium text-site-muted">
                {{ __('website.search.results_for', ['query' => $search]) }}
            </p>
            <ul class="mt-3 grid gap-3">
                @foreach ($results as $result)
                    <li>
                        <a href="{{ $result['url'] }}"
                            class="group block rounded-xl border border-site-border bg-white p-5 hover:border-site-red focus-visible:outline-2 focus-visible:outline-site-red">
                            <span class="text-sm font-medium text-site-red">{{ __('website.search.scopes.'.$result['scope']) }}</span>
                            <h2 class="mt-1 text-xl font-semibold wrap-break-word text-site-night group-hover:underline">{{ $result['title'] }}</h2>
                        </a>
                    </li>
                @endforeach
            </ul>

            @if ($results->hasPages())
                <div class="mt-4 flex justify-end">
                    {{ $results->onEachSide(1)->links('components.site.pagination', ['paginationLabel' => __('website.search.results')]) }}
                </div>
            @endif
        @endif
    </div>
</x-site.layout>
