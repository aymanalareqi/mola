@use(App\Support\PublicUrl)

<x-site.layout :title="$service->title">
    <x-site.services-layout :service-title="$service->title">
        <article class="rounded-2xl border border-site-border bg-white px-4 py-6 shadow-sm sm:py-10" aria-labelledby="service-title">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h2 id="service-title" class="flex min-w-0 items-center gap-4 text-2xl leading-8 font-bold wrap-break-word text-site-night sm:gap-6">
                    <img src="{{ $service->iconUrl() }}" alt="" class="max-h-14 max-w-14 shrink-0 object-contain">
                    <span class="min-w-0">{{ $service->title }}</span>
                </h2>
                <a href="{{ $service->accepts_requests ? $service->requestUrl() : PublicUrl::route('contact.index') }}" class="inline-flex min-h-12 w-full items-center justify-center rounded-[10px] bg-site-red px-5 py-2 text-center font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red sm:max-w-[302px]">
                    {{ __($service->accepts_requests ? 'website.service_requests.apply' : 'website.services.ask_about_service') }}
                </a>
            </div>

            @if ($cover = $service->coverUrl())
                <div class="relative mx-auto mt-8 aspect-7/4 max-w-[700px] overflow-hidden rounded-2xl">
                    <img src="{{ $cover }}" alt="" width="700" height="400" class="size-full object-cover">
                    <span class="pointer-events-none absolute inset-0 bg-black/20" aria-hidden="true"></span>
                </div>
            @endif

            @if (filled($service->description) || filled($service->summary))
                <p class="mt-6 leading-7 wrap-break-word whitespace-pre-line text-site-ink">{{ $service->description ?: $service->summary }}</p>
            @endif

            <x-site.share-links :url="$service->publicUrl()" />
        </article>
    </x-site.services-layout>
</x-site.layout>
