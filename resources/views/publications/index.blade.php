@use(App\Enums\PublicationType)
@use(App\Support\PublicUrl)

@php
    $sections = [
        PublicationType::Research->routeName() => ['website.publications.research', 'ministry/message'],
        PublicationType::Guides->routeName() => ['website.publications.guides', 'publications/guides'],
        'publications.archive' => ['website.publications.archive', 'gazette/section-archive'],
    ];
    $title = __($sections[$currentSection][0]);
@endphp

<x-site.layout :title="$title">
    <div class="site-container py-6 sm:py-9">
        <x-site.page-heading class="site-page-heading--ministry">
            {{ __('website.navigation.publications') }}
            <x-slot:description>{{ __('website.publications.intro') }}</x-slot:description>
        </x-site.page-heading>

        <div class="mt-6 grid items-start gap-5 lg:mt-8 lg:grid-cols-[minmax(0,264px)_minmax(0,1fr)] lg:gap-7.5">
            <nav aria-labelledby="publication-sections" class="rounded-xl border border-site-border bg-site-paper p-3.5">
                <h2 id="publication-sections" class="mb-3 px-2 font-bold text-site-muted">{{ __('website.publications.sections') }}</h2>
                <ul class="grid gap-2 sm:grid-cols-2 lg:grid-cols-1">
                    @foreach ($sections as $route => [$label, $icon])
                        <li class="min-w-0">
                            <a href="{{ PublicUrl::route($route) }}" @if ($currentSection === $route) aria-current="page" @endif
                                @class([
                                    'flex min-h-11 items-center gap-2.5 rounded-lg px-2.5 py-2 font-medium focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red',
                                    'bg-site-red font-semibold text-white' => $currentSection === $route,
                                    'text-site-muted hover:bg-site-red/10 hover:text-site-red' => $currentSection !== $route,
                                ])>
                                <x-site.icon :name="$icon" class="size-5" />
                                {{ __($label) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <section class="min-w-0" aria-labelledby="publication-list-title">
                <div class="rounded-2xl border border-site-border bg-white p-4 sm:p-8">
                    <h2 id="publication-list-title" class="mb-5 flex items-center gap-2.5 text-xl font-bold text-site-night sm:text-2xl">
                        <span aria-hidden="true" class="h-7 w-1.25 shrink-0 rounded-sm bg-site-red"></span>
                        {{ $title }}
                    </h2>
                    <form action="{{ PublicUrl::route($currentSection) }}" method="get" role="search" class="flex gap-3 border-t border-site-border pt-4">
                        <label for="publication-search" class="sr-only">{{ __('website.publications.search') }}</label>
                        <input id="publication-search" name="q" type="search" value="{{ $search }}" maxlength="100"
                            placeholder="{{ __('website.publications.search') }}"
                            class="min-h-12 min-w-0 flex-1 rounded-lg border border-site-border px-3 text-site-ink focus-visible:outline-2 focus-visible:outline-site-red sm:px-4">
                        <button type="submit" class="min-h-12 shrink-0 rounded-lg bg-site-red px-4 font-bold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red sm:px-9">
                            {{ __('website.news.search_button') }}
                        </button>
                    </form>
                </div>

                @if ($publications->isEmpty())
                    <p class="mt-4 rounded-xl border border-site-border px-5 py-8 text-center text-site-muted">
                        {{ __($search === '' ? 'website.publications.empty' : 'website.publications.no_results') }}
                    </p>
                @else
                    <ul class="mt-4 grid gap-x-6 gap-y-4 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($publications as $publication)
                            <li data-card-reveal class="min-w-0"><x-site.publication-card :publication="$publication" /></li>
                        @endforeach
                    </ul>
                @endif

                @if ($publications->hasPages())
                    <div class="mt-4 flex justify-end">{{ $publications->onEachSide(1)->links('components.site.pagination', ['paginationLabel' => __('website.publications.pagination')]) }}</div>
                @endif
            </section>
        </div>
    </div>
</x-site.layout>
