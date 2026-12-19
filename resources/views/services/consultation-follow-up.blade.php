@use(App\Support\PublicUrl)

@php
    $referenceInput = old('reference');
    $emailInput = old('email');
@endphp

<x-site.layout :title="__($tracking === 'services.request-' ? 'website.service_requests.follow_up' : 'website.consultation.follow_up')">
    <x-site.services-layout :follow-up="true">
        <section class="rounded-2xl border border-site-border bg-white p-5 sm:p-8" aria-labelledby="follow-up-heading">
            <h2 id="follow-up-heading" class="flex items-center gap-3 text-2xl font-semibold text-site-night">
                <span class="h-7 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                {{ __($tracking === 'services.request-' ? 'website.service_requests.follow_up' : 'website.consultation.follow_up') }}
            </h2>
            <p class="mt-3 text-site-muted">{{ __($tracking === 'services.request-' ? 'website.service_requests.follow_up_intro' : 'website.consultation.follow_up_intro') }}</p>

            @if (session('access_requested'))
                <p role="status" class="mt-4 rounded-lg bg-site-paper p-3">{{ __('website.consultation.access_requested') }}</p>
            @endif
            @if (session('link_unavailable'))
                <p role="alert" class="mt-4 rounded-lg bg-site-paper p-3 text-site-red">{{ __('website.consultation.link_unavailable') }}</p>
            @endif

            <form action="{{ PublicUrl::route($tracking.'send-link') }}" method="post" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                <div>
                    <label for="consultation-reference" class="mb-1.5 block font-medium">{{ __('website.consultation.reference_label') }}</label>
                    <input id="consultation-reference" name="reference" value="{{ is_scalar($referenceInput) ? $referenceInput : '' }}" type="text" inputmode="numeric" dir="ltr" required maxlength="19"
                        @error('reference') aria-invalid="true" aria-describedby="consultation-reference-error" @enderror
                        class="min-h-12 w-full rounded-lg border border-site-border px-3 focus-visible:outline-2 focus-visible:outline-site-red">
                    @error('reference')
                        <p id="consultation-reference-error" class="mt-1 text-sm text-site-red">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="consultation-email" class="mb-1.5 block font-medium">{{ __('website.contact.email') }}</label>
                    <input id="consultation-email" name="email" value="{{ is_string($emailInput) ? $emailInput : '' }}" type="email" autocomplete="email" dir="ltr" required maxlength="255"
                        @error('email') aria-invalid="true" aria-describedby="consultation-email-error" @enderror
                        class="min-h-12 w-full rounded-lg border border-site-border px-3 focus-visible:outline-2 focus-visible:outline-site-red">
                    @error('email')
                        <p id="consultation-email-error" class="mt-1 text-sm text-site-red">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="min-h-12 w-fit cursor-pointer rounded-lg bg-site-red px-5 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red sm:col-span-2">
                    {{ __('website.consultation.send_link') }}
                </button>
            </form>
        </section>
    </x-site.services-layout>
</x-site.layout>
