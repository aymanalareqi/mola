@use(App\Support\PublicUrl)

<x-site.layout :title="__('website.navigation.electronic_services')">
    <x-site.services-layout>
        <section aria-labelledby="service-directory" class="rounded-2xl border border-site-border bg-white p-4 sm:p-8">
            <h2 id="service-directory" class="flex items-center gap-3 border-b border-site-border pb-4 text-2xl font-semibold text-site-night sm:pb-6">
                <span class="h-7 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                {{ __('website.services.directory') }}
            </h2>

            <form action="{{ PublicUrl::route('services.index') }}" method="get" role="search" class="mt-4 flex gap-3 sm:gap-4">
                <label for="directory-query" class="sr-only">{{ __('website.services.search') }}</label>
                <input id="directory-query" name="q" type="search" value="{{ $search }}" maxlength="100"
                    placeholder="{{ __('website.services.search') }}"
                    class="min-h-12 w-full min-w-0 rounded-lg border border-site-border bg-white px-4 focus-visible:outline-2 focus-visible:outline-site-red">
                <button type="submit" class="min-h-12 shrink-0 cursor-pointer rounded-lg bg-site-red px-4 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red sm:px-10">
                    {{ __('website.news.search_button') }}
                </button>
            </form>
        </section>

        @if ($services->isNotEmpty())
            <ul class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3 xl:gap-6">
                @foreach ($services as $service)
                    <li class="min-w-0">
                        <a href="{{ $service->publicUrl() }}"
                            class="group flex h-full flex-col items-center gap-5 rounded-2xl border border-site-border bg-white px-4 py-7 hover:border-site-red focus-visible:outline-2 focus-visible:outline-site-red">
                            <img src="{{ $service->iconUrl() }}" alt="" class="max-h-14 max-w-14 object-contain">
                            <div class="w-full">
                                <h3 class="text-center text-xl leading-8 font-bold wrap-break-word text-site-night group-hover:text-site-red">{{ $service->title }}</h3>
                                @if (filled($service->summary))
                                    <p class="mt-1.5 text-sm leading-[22px] wrap-break-word text-site-muted">{{ $service->summary }}</p>
                                @endif
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
            @if ($services->hasPages())
                <div class="flex justify-end">
                    {{ $services->onEachSide(1)->links('components.site.pagination', ['paginationLabel' => __('website.services.directory')]) }}
                </div>
            @endif
        @else
            <p class="rounded-xl border border-site-border p-6 text-center text-site-muted">{{ __('website.services.no_results') }}</p>
        @endif
    </x-site.services-layout>
</x-site.layout>
