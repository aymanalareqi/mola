@use(App\Support\PublicUrl)

<x-site.layout :title="__('website.consultation.open_conversation')">
    <x-site.services-layout :follow-up="true">
        <section class="rounded-2xl border border-site-border bg-white p-5 sm:p-8">
            <h2 class="text-2xl font-semibold text-site-night">{{ __('website.consultation.open_conversation') }}</h2>
            <p class="mt-3 text-site-muted">{{ __('website.consultation.open_intro') }}</p>

            <form action="{{ PublicUrl::route($tracking.'redeem', ['serviceRequest' => $reference]) }}" method="post"
                class="mt-5 flex flex-wrap items-center gap-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <button type="submit" class="min-h-12 cursor-pointer rounded-lg bg-site-red px-5 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
                    {{ __('website.consultation.open_conversation') }}
                </button>
                <a href="{{ PublicUrl::route($tracking.'follow-up') }}" class="font-medium text-site-red hover:underline">
                    {{ __('website.consultation.send_link') }}
                </a>
            </form>
        </section>
    </x-site.services-layout>
</x-site.layout>
