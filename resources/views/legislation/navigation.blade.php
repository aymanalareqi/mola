@use(App\Support\PublicUrl)

@php
    $links = [
        ['constitution', 'legislation/constitution', 'legislation.index', 'legislation.index', 'legislation.localized.index'],
        ['laws', 'services/scales', 'legislation.laws.index', 'legislation.laws.*'],
        ['regulations', 'legislation/regulations', 'legislation.regulations.index', 'legislation.regulations.*'],
        ['agreements', 'legislation/agreements', 'legislation.agreements.index', 'legislation.agreements.*'],
        ['treaties', 'ministry/mandates', 'legislation.treaties.index', 'legislation.treaties.*'],
        ['decisions', 'legislation/decisions', 'legislation.decisions.index', 'legislation.decisions.*'],
    ];
@endphp

<nav class="rounded-xl border border-site-border bg-site-paper px-3.5 py-4 print:hidden" aria-label="{{ __('website.ministry.sections') }}">
    <p class="mb-4 text-lg font-semibold text-[#747b84]">{{ __('website.ministry.sections') }}</p>
    <ul class="grid gap-2 sm:grid-cols-2 lg:grid-cols-1">
        @foreach ($links as $link)
            @php
                [$key, $icon, $route] = $link;
                $active = $route && request()->routeIs(...array_slice($link, 3));
                $subcategories = $navigationGroups->get($key);
                $showCategories = $subcategories !== null;
                $selectedCategory = $active ? ($category ?? null) : null;
                $categoryListId = $key === 'treaties' ? 'treaty-categories' : 'agreement-categories';
            @endphp
            <li @if ($showCategories) x-data="{ expanded: @js($active) }" @endif class="relative">
                @if ($route)
                    <a href="{{ PublicUrl::route($route) }}" @if ($active && (! $showCategories || ($category ?? null) === null)) aria-current="page" @endif
                        @class([
                            'flex min-h-[42px] items-center gap-2.5 rounded-lg px-2.5 py-2 focus-visible:outline-2 focus-visible:outline-site-red',
                            'bg-[#b52630] font-semibold text-white' => $active,
                            'font-medium text-site-muted hover:bg-site-border' => ! $active,
                            'pe-12' => $showCategories,
                        ])>
                        <x-site.icon :name="$icon" class="size-5" />
                        {{ __('website.legislation.'.$key) }}
                    </a>
                    @if ($showCategories)
                        <button type="button" aria-controls="{{ $categoryListId }}" aria-expanded="{{ $active ? 'true' : 'false' }}" x-bind:aria-expanded="expanded.toString()"
                            x-on:click="expanded = ! expanded" aria-label="{{ __('website.'.$key.'.toggle_categories') }}"
                            class="absolute end-0 top-0 grid h-[42px] w-11 place-items-center rounded-lg focus-visible:outline-2 focus-visible:-outline-offset-2 {{ $active ? 'text-white focus-visible:outline-white' : 'text-site-muted focus-visible:outline-site-red' }}">
                            <x-site.icon name="legislation/agreements/categories-chevron" class="size-5" x-bind:class="{ 'rotate-180': expanded }" />
                        </button>
                        <ul id="{{ $categoryListId }}" x-show="expanded" @if (! $active) style="display: none" @endif class="mt-1 list-disc space-y-0.5 ps-11 pe-2 text-base leading-[1.65] font-semibold text-site-muted">
                            @foreach ($subcategories as $option)
                                <li>
                                    <a href="{{ PublicUrl::route($route, ['category' => (string) $option->id]) }}"
                                        @if ($selectedCategory === $option->id) aria-current="page" @endif
                                        @class([
                                            'block rounded-sm py-1.5 hover:text-site-red focus-visible:outline-2 focus-visible:outline-site-red',
                                            'font-semibold text-site-red' => $selectedCategory === $option->id,
                                        ])>
                                        {{ $option->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @else
                    <span class="flex min-h-[42px] items-center gap-2.5 rounded-lg px-2.5 py-2 font-medium text-site-muted">
                        <x-site.icon :name="$icon" class="size-5" />
                        {{ __('website.legislation.'.$key) }}
                    </span>
                @endif
            </li>
        @endforeach
    </ul>
</nav>
