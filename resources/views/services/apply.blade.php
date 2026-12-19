@use(App\Support\PublicUrl)
@use(App\Support\ServiceRequestSubmission)
@php($receipt = session('service_request_receipt'))

<x-site.layout :title="$service->title">
    <x-site.services-layout :service-title="$service->title">
        <section class="rounded-2xl border border-site-border bg-white p-5 sm:p-8" aria-labelledby="service-request-title">
            <h2 id="service-request-title" class="mb-5 text-2xl font-semibold text-site-night">{{ $service->title }}</h2>

            @if ($receipt)
                <div role="status" class="rounded-xl bg-site-paper p-4">
                    <p class="font-semibold">{{ __('website.service_requests.received') }}</p>
                    <p class="mt-2">{{ __('website.consultation.reference', ['reference' => $receipt['reference']]) }}</p>
                    <p class="mt-2">{{ __($receipt['link_sent'] ? 'website.consultation.link_sent' : 'website.consultation.initial_mail_failed') }}</p>
                    <a href="{{ PublicUrl::route('services.request-follow-up') }}" class="mt-3 inline-block font-medium text-site-red underline">
                        {{ __('website.service_requests.follow_up') }}
                    </a>
                </div>
            @else
                @error('submission')
                    <p role="alert" class="mb-4 rounded-lg bg-site-paper p-3 text-site-red">{{ $message }}</p>
                @enderror

                <form method="post" enctype="multipart/form-data" action="{{ PublicUrl::route('services.submit', ['service' => $service->slug]) }}" class="grid gap-4 sm:grid-cols-2">
                    @csrf
                    <input type="hidden" name="form_version" value="{{ $service->formVersion() }}">
                    @php($labels = ServiceRequestSubmission::labels($service->isConsultation()))
                    <x-site.service-request-input field="full_name" :label="$labels['full_name']" :limit="150" autocomplete="name" required />
                    <x-site.service-request-input field="email" :label="$labels['email']" :limit="255" type="email" autocomplete="email" required />
                    <x-site.service-request-input field="phone" :label="__('website.services.phone_optional')" :limit="32" type="tel" autocomplete="tel" />
                    <x-site.service-request-input field="subject" :label="$labels['subject']" :limit="180" required />
                    <x-site.service-request-input field="message" :label="$labels['message']" :limit="5000" type="textarea" required class="sm:col-span-2" />

                    @foreach ($service->requestFields() as $index => $field)
                        <x-site.service-request-input
                            :field="'answers.'.$index"
                            :name="'answers['.$index.']'"
                            :label="ServiceRequestSubmission::fieldLabel($field)"
                            :type="$field['type']"
                            :limit="$field['type'] === 'textarea' ? 5000 : 255"
                            :required="$field['required']"
                            :class="$field['type'] !== 'text' ? 'sm:col-span-2' : ''"
                        />
                    @endforeach

                    <button type="submit" class="min-h-12 w-fit cursor-pointer rounded-lg bg-site-red px-5 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red sm:col-span-2">
                        {{ __('website.services.submit') }}
                    </button>
                </form>
            @endif
        </section>
    </x-site.services-layout>
</x-site.layout>
