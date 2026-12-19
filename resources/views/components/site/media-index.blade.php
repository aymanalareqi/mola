@props(['section', 'entries', 'search' => ''])

<x-site.layout :title="__('website.'.$section.'.title')">
    <div class="site-container py-6 sm:py-9">
        <x-site.page-heading class="site-page-heading--ministry">
            {{ __('website.navigation.media_center') }}
            <x-slot:description>{{ __('website.media.intro') }}</x-slot:description>
        </x-site.page-heading>

        <div class="mt-6 grid items-start gap-5 lg:mt-8 lg:grid-cols-[minmax(0,264px)_minmax(0,1fr)] lg:gap-7.5">
            <x-site.media-navigation :section="$section" />

            <section class="min-w-0" aria-labelledby="media-title">
                <div class="rounded-2xl border border-site-border p-4 sm:p-[34px]">
                    <h2 id="media-title" @class([
                        'flex items-center gap-3 text-xl font-semibold text-site-night sm:text-2xl',
                        'mb-6' => isset($filters),
                    ])>
                        <span class="h-7 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                        {{ __('website.'.$section.'.title') }}
                    </h2>
                    {{ $filters ?? '' }}
                </div>

                @if ($entries->isEmpty())
                    <p class="mt-6 text-site-muted">{{ __($search === '' ? 'website.'.$section.'.empty' : 'website.media.no_results') }}</p>
                @else
                    {{ $slot }}
                    @if ($entries->hasPages())
                        <div class="mt-4 flex justify-end">
                            {{ $entries->onEachSide(1)->links('components.site.pagination', ['paginationLabel' => __('website.'.$section.'.title')]) }}
                        </div>
                    @endif
                @endif
            </section>
        </div>
    </div>
</x-site.layout>
