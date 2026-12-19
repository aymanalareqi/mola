@use(App\Support\PublicUrl)

<x-site.services-layout :consultation="true">
    <h2 id="consultation-heading" class="flex items-center gap-3 rounded-2xl border border-site-border bg-white p-4 text-2xl font-semibold text-site-night sm:p-8">
        <span class="h-7 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
        @if ($service->icon_path)
            <img src="{{ $service->iconUrl() }}" alt="" class="max-h-14 max-w-14 shrink-0 object-contain">
        @endif
        <span class="min-w-0 wrap-break-word">{{ $service->title }}</span>
    </h2>

    @if ($cover = $service->coverUrl())
        <img src="{{ $cover }}" alt="" class="mx-auto aspect-7/4 w-full max-w-[700px] rounded-2xl object-cover">
    @endif

    <section aria-labelledby="consultation-heading" class="relative isolate overflow-hidden rounded-2xl bg-[#fff8ef] p-4 sm:p-8"
        style="background-image: url('{{ asset('images/mola/site/services/pattern.svg') }}')">
        @if ($sent)
            <div role="status" class="rounded-2xl border border-site-border bg-white p-5">
                <p class="text-lg font-semibold text-site-night">{{ __('website.services.sent') }}</p>
                <p class="mt-2 font-medium">{{ __('website.consultation.reference', ['reference' => $reference]) }}</p>
                <p class="mt-2 text-site-muted">{{ __($linkSent ? 'website.consultation.link_sent' : 'website.consultation.initial_mail_failed') }}</p>
                <a href="{{ PublicUrl::route('services.consultation-follow-up') }}" class="mt-3 inline-block font-medium text-site-red underline">
                    {{ __('website.consultation.follow_up') }}
                </a>
            </div>
        @else
            <form wire:submit="send" class="grid gap-4 sm:grid-cols-2">
                <p class="rounded-xl bg-white px-3 py-2.5 wrap-break-word whitespace-pre-line text-site-ink sm:col-span-2">{{ $service->description ?: __('website.services.instructions') }}</p>
                <x-site.consultation-field field="full_name" :label="__('website.contact.full_name')" maxlength="150" autocomplete="name" required />
                <x-site.consultation-field field="email" type="email" :label="__('website.contact.email')" maxlength="255" autocomplete="email" required />
                <x-site.consultation-field field="phone" type="tel" :label="__('website.services.phone_optional')" maxlength="32" autocomplete="tel" />
                <x-site.consultation-field field="subject" :label="__('website.services.subject')" maxlength="180" required />
                <x-site.consultation-field field="message" type="textarea" :label="__('website.services.message')" maxlength="5000" required class="sm:col-span-2" />

                @error('submission')
                    <p role="alert" class="rounded-lg bg-white px-3 py-2.5 font-medium text-site-red sm:col-span-2">{{ $message }}</p>
                @enderror

                <button type="submit" wire:loading.attr="disabled" wire:target="send"
                    class="inline-flex min-h-12 w-fit cursor-pointer items-center justify-center gap-2 rounded-lg bg-site-red px-5 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red disabled:opacity-60 sm:col-span-2 sm:justify-self-end">
                    <img src="{{ asset('images/mola/site/services/send.svg') }}" alt="" class="rtl:-scale-x-100">
                    {{ __('website.services.submit') }}
                </button>
            </form>
        @endif
    </section>
</x-site.services-layout>
