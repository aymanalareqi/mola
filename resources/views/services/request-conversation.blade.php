@use(App\Support\PublicUrl)
@use(App\Support\ServiceRequestSubmission)

@php($replyInput = old('message'))

<x-site.layout :title="__($tracking === 'services.request-' ? 'website.service_requests.follow_up' : 'website.consultation.follow_up')">
    <x-site.services-layout :follow-up="true">
        <div class="rounded-2xl border border-site-border bg-white p-5 sm:p-8">
            <h2 id="consultation-topic" dir="auto" class="text-2xl font-semibold wrap-break-word text-site-night">{{ $serviceRequest->subject }}</h2>
            <p class="mt-2 text-site-muted">{{ $serviceRequest->serviceTitle() }}</p>
            <p class="mt-2 text-site-muted">{{ __('website.consultation.reference', ['reference' => $serviceRequest->getKey()]) }} · {{ $serviceRequest->status->getLabel() }}</p>
            @if ($serviceRequest->answers)
                <dl class="mt-4 grid gap-3 border-t border-site-border pt-4 sm:grid-cols-2">
                    @foreach ($serviceRequest->answers as $position => $answer)
                        <div class="min-w-0">
                            <dt class="font-medium">{{ ServiceRequestSubmission::fieldLabel($answer) }}</dt>
                            <dd class="mt-1 wrap-break-word">
                                @if ($answer['type'] === 'pdf')
                                    <a href="{{ PublicUrl::route($tracking.'attachment', ['serviceRequest' => $serviceRequest->id, 'field' => $position]) }}" class="text-site-red underline">{{ __('website.service_requests.download') }}</a>
                                @else
                                    <span dir="auto" class="whitespace-pre-wrap">{{ $answer['value'] }}</span>
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
            @endif
        </div>

        <section id="consultation-conversation" aria-labelledby="consultation-topic" class="grid scroll-mt-4 gap-4 rounded-2xl bg-[#fff8ef] p-4 sm:p-8"
            style="background-image: url('{{ asset('images/mola/site/services/pattern.svg') }}')">
            <ol class="grid min-w-0 gap-3">
                @if (! $replies->hasMorePages())
                    <x-site.service-request-bubble :message="$serviceRequest->message" :sent-at="$serviceRequest->created_at" />
                @endif
                @foreach ($replies->getCollection()->reverse() as $reply)
                    <x-site.service-request-bubble :message="$reply->message" :sent-at="$reply->created_at" :staff="$reply->from_staff" />
                @endforeach
            </ol>

            @if ($replies->hasPages())
                <nav class="flex flex-wrap gap-4 text-sm font-medium text-site-red" aria-label="{{ __('website.consultation.reply_pages') }}">
                    @if ($replies->nextPageUrl())
                        <a href="{{ $replies->nextPageUrl() }}" class="underline">{{ __('website.consultation.older_replies') }}</a>
                    @endif
                    @if ($replies->previousPageUrl())
                        <a href="{{ $replies->previousPageUrl() }}" class="underline">{{ __('website.consultation.newer_replies') }}</a>
                    @endif
                </nav>
            @endif

            @if (session('reply_sent') === true)
                <p role="status" class="rounded-lg bg-white p-3">{{ __('website.consultation.reply_sent') }}</p>
            @elseif (session('reply_sent') === false)
                <p role="alert" class="rounded-lg bg-white p-3 text-site-red">{{ __('website.contact.rate_limit') }}</p>
            @endif

            <form method="post" action="{{ PublicUrl::route($tracking.'reply', ['serviceRequest' => $serviceRequest->getKey()]) }}" class="grid gap-2">
                @csrf
                <label for="consultation-reply" class="font-medium">{{ __('website.consultation.reply') }}</label>
                <textarea id="consultation-reply" name="message" required maxlength="5000" rows="3" dir="auto"
                    @error('message') aria-invalid="true" aria-describedby="consultation-reply-error" @enderror
                    class="w-full min-w-0 rounded-xl border border-site-border bg-white px-3 py-2.5 focus-visible:outline-2 focus-visible:outline-site-red">{{ is_string($replyInput) ? $replyInput : '' }}</textarea>
                @error('message')
                    <p id="consultation-reply-error" role="alert" class="text-sm text-site-red">{{ $message }}</p>
                @enderror
                <button type="submit" class="inline-flex min-h-12 w-fit cursor-pointer items-center gap-2 justify-self-end rounded-lg bg-site-red px-5 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
                    <img src="{{ asset('images/mola/site/services/send.svg') }}" alt="" class="rtl:-scale-x-100">
                    {{ __('website.consultation.send_reply') }}
                </button>
            </form>
        </section>
    </x-site.services-layout>
</x-site.layout>
