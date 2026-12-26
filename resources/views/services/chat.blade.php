@use(App\Support\PublicUrl)
@use(App\Support\SiteSettings)

@php($chatUrl = SiteSettings::current()->chatUrl())

<x-site.layout :title="__('website.navigation.electronic_services')">
    <div class="site-container py-6 sm:py-9">
        <x-site.page-heading class="site-page-heading--ministry">
            {{ __('website.navigation.electronic_services') }}
            <x-slot:description>{{ __('website.services.intro') }}</x-slot:description>
        </x-site.page-heading>

        <section aria-labelledby="legal-chat-heading" class="mt-3">
            <div class="rounded-2xl border border-site-border bg-white p-4 sm:p-8">
                <h2 id="legal-chat-heading" class="flex items-center gap-3 text-xl font-semibold text-site-night sm:text-2xl">
                    <span class="h-7 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                    {{ __('website.services.consultation') }}
                </h2>
            </div>

            <div class="mt-4 rounded-2xl bg-site-paper bg-repeat p-2 sm:p-4"
                style="background-image: url('{{ asset('images/mola/site/services/pattern.svg') }}')">
                <iframe src="{{ $chatUrl }}"
                    title="{{ __('website.services.consultation') }}"
                    class="block h-[clamp(28rem,75svh,42rem)] w-full rounded-xl bg-white"
                    referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>

            <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm">
                <a href="{{ $chatUrl }}" target="_blank" rel="noopener noreferrer"
                    class="text-site-muted underline hover:text-site-red">
                    {{ __('website.services.open_chat') }}
                </a>
                <a href="{{ PublicUrl::route('services.directory') }}" class="text-site-muted underline hover:text-site-red">
                    {{ __('website.services.directory') }}
                </a>
                <a href="{{ PublicUrl::route('services.request-follow-up') }}" class="text-site-muted underline hover:text-site-red">
                    {{ __('website.service_requests.follow_up') }}
                </a>
            </div>
        </section>
    </div>
</x-site.layout>
