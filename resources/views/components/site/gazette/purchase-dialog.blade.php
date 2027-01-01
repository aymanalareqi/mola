@use(App\Support\GazetteVerification)
@use(App\Support\MediaContent)
@use(App\Support\PublicUrl)
@props(['issue', 'methods', 'open' => false])
@php($oldValue = fn (string $key): string => is_scalar(old($key)) ? (string) old($key) : '')

<div class="w-full sm:w-[300px]" x-data x-init="if (@js($open)) $nextTick(() => $refs.purchase.showModal())">
    <button id="gazette-purchase-opener-{{ $issue->getKey() }}" type="button" x-ref="opener" x-on:click="$refs.purchase.showModal()"
        aria-haspopup="dialog" aria-controls="gazette-purchase-dialog-{{ $issue->getKey() }}"
        class="inline-flex min-h-12 w-full cursor-pointer items-center justify-center gap-2.5 rounded-[10px] border border-site-red px-6 font-medium text-site-red hover:bg-site-red hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
        {{ __('website.gazette.purchase.title') }}
    </button>

    <dialog id="gazette-purchase-dialog-{{ $issue->getKey() }}" x-ref="purchase" x-on:close="$refs.opener.focus({ preventScroll: true })"
        aria-labelledby="gazette-purchase-title-{{ $issue->getKey() }}" aria-describedby="gazette-purchase-intro-{{ $issue->getKey() }}"
        class="site-gazette-dialog fixed inset-0 m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-[600px] overflow-y-auto overscroll-contain rounded-[14px] border border-site-border bg-white p-5 text-site-ink shadow-sm backdrop:bg-black/40 sm:p-6">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-2.5">
                <img src="{{ asset('images/mola/site/gazette/purchase/download.svg') }}" alt="" width="38" height="42" class="shrink-0">
                <div>
                    <h2 id="gazette-purchase-title-{{ $issue->getKey() }}" class="text-xl font-semibold text-site-ink">{{ __('website.gazette.purchase.title') }}</h2>
                    <p id="gazette-purchase-intro-{{ $issue->getKey() }}" class="mt-1 text-site-muted">{{ __('website.gazette.purchase.intro') }}</p>
                </div>
            </div>
            <button type="button" x-on:click="$refs.purchase.close()" autofocus aria-label="{{ __('website.gazette.purchase.cancel') }}" class="grid size-11 shrink-0 cursor-pointer place-items-center rounded-lg focus-visible:outline-2 focus-visible:outline-site-red">
                <x-site.icon name="icons/close" class="size-6 text-site-night" />
            </button>
        </div>

        <form method="post" enctype="multipart/form-data" action="{{ PublicUrl::route('gazette.purchase.store', ['slug' => $issue->slug]) }}"
            class="mt-5 grid gap-4" x-data="{ method: @js($oldValue('payment_method_id')) }">
            @csrf
            <input type="hidden" name="quote" value="{{ $issue->price }} {{ $issue->currency_code }}">
            @error('quote', 'gazettePurchase') <p role="alert" class="rounded-lg bg-site-paper p-3 text-site-red">{{ $message }}</p> @enderror
            <div class="grid gap-2">
                <label for="buyer-name-{{ $issue->getKey() }}" class="font-semibold">{{ __('website.gazette.purchase.name') }} <span class="text-site-red" aria-hidden="true">*</span></label>
                <input id="buyer-name-{{ $issue->getKey() }}" name="buyer_name" autocomplete="name" required maxlength="150" value="{{ $oldValue('buyer_name') }}"
                    class="min-h-12 rounded-[9px] border border-site-border px-4 focus-visible:outline-2 focus-visible:outline-site-red">
                @error('buyer_name', 'gazettePurchase') <p role="alert" class="text-sm text-site-red">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-2">
                <label for="buyer-email-{{ $issue->getKey() }}" class="font-semibold">{{ __('website.contact.email') }} <span class="text-site-red" aria-hidden="true">*</span></label>
                <input id="buyer-email-{{ $issue->getKey() }}" name="buyer_email" type="email" dir="ltr" autocomplete="email" required maxlength="255" value="{{ $oldValue('buyer_email') }}"
                    class="min-h-12 rounded-[9px] border border-site-border px-4 focus-visible:outline-2 focus-visible:outline-site-red">
                @error('buyer_email', 'gazettePurchase') <p role="alert" class="text-sm text-site-red">{{ $message }}</p> @enderror
            </div>
            <dl class="grid gap-2 rounded-lg bg-site-paper px-4 py-3 text-sm">
                <div class="flex flex-wrap items-center gap-2">
                    <dt class="flex items-center gap-2 text-site-muted">
                        <img src="{{ asset('images/mola/site/gazette/purchase/documents.svg') }}" alt="" width="20" height="20">
                        {{ __('website.gazette.purchase.issue') }}
                    </dt>
                    <dd class="font-semibold">{{ $issue->title }}</dd>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <dt class="flex items-center gap-2 text-site-muted">
                        <img src="{{ asset('images/mola/site/gazette/purchase/banknote.svg') }}" alt="" width="20" height="20">
                        {{ __('website.gazette.purchase.price') }}
                    </dt>
                    <dd class="font-semibold text-site-red"><bdi>{{ $issue->price }} {{ $issue->currency_code }}</bdi></dd>
                </div>
            </dl>
            <div class="grid gap-2">
                <label for="payment-method-{{ $issue->getKey() }}" class="font-semibold">{{ __('website.gazette.purchase.method') }} <span class="text-site-red" aria-hidden="true">*</span></label>
                <div class="relative">
                    <select id="payment-method-{{ $issue->getKey() }}" name="payment_method_id" x-model="method" required class="min-h-12 w-full appearance-none rounded-[9px] border border-site-border bg-white ps-4 pe-11 focus-visible:outline-2 focus-visible:outline-site-red">
                        <option value="">{{ __('website.gazette.purchase.choose_method') }}</option>
                        @foreach ($methods as $method)
                            <option value="{{ $method->id }}" @selected($oldValue('payment_method_id') === (string) $method->id)>{{ $method->name }}</option>
                        @endforeach
                    </select>
                    <x-site.icon name="icons/chevron-down" class="size-6 text-site-muted pointer-events-none absolute end-3 top-1/2 -translate-y-1/2" />
                </div>
                @error('payment_method_id', 'gazettePurchase') <p role="alert" class="text-sm text-site-red">{{ $message }}</p> @enderror
            </div>
            @foreach ($methods as $method)
                <div x-show="method === '{{ $method->id }}'" style="display: none" class="rounded-lg bg-site-paper p-4">
                    <p class="font-semibold">{{ __('website.gazette.purchase.instructions') }}</p>
                    <div class="mt-2 leading-7 text-site-muted">{{ MediaContent::render($method->instructions) }}</div>
                </div>
            @endforeach
            <div class="grid gap-2">
                <label for="transfer-reference-{{ $issue->getKey() }}" class="font-semibold">{{ __('website.gazette.purchase.transfer_reference') }} <span class="text-site-red" aria-hidden="true">*</span></label>
                <input id="transfer-reference-{{ $issue->getKey() }}" name="transfer_reference" dir="auto" required maxlength="100" value="{{ $oldValue('transfer_reference') }}"
                    class="min-h-12 rounded-[9px] border border-site-border px-4 focus-visible:outline-2 focus-visible:outline-site-red">
                @error('transfer_reference', 'gazettePurchase') <p role="alert" class="text-sm text-site-red">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-2">
                <label for="transfer-receipt-{{ $issue->getKey() }}" class="font-semibold">{{ __('website.gazette.purchase.transfer_receipt') }} <span class="text-site-red" aria-hidden="true">*</span></label>
                <input id="transfer-receipt-{{ $issue->getKey() }}" name="transfer_receipt" type="file" required accept=".pdf,.jpg,.jpeg,.png"
                    aria-describedby="transfer-receipt-help-{{ $issue->getKey() }}"
                    class="min-h-12 w-full min-w-0 rounded-[9px] border border-site-border p-2 text-sm file:me-3 file:rounded-md file:bg-site-paper file:px-3 file:py-2 file:font-medium focus-visible:outline-2 focus-visible:outline-site-red">
                <p id="transfer-receipt-help-{{ $issue->getKey() }}" class="text-sm text-site-muted">{{ __('website.gazette.purchase.transfer_receipt_help') }}</p>
                @error('transfer_receipt', 'gazettePurchase') <p role="alert" class="text-sm text-site-red">{{ $message }}</p> @enderror
            </div>
            @if (GazetteVerification::configured())
                <div class="cf-turnstile mx-auto" data-sitekey="{{ config('services.turnstile.site_key') }}"
                    data-language="{{ app()->getLocale() }}" data-size="compact" data-theme="light"></div>
                @once
                    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                @endonce
                @error('verification', 'gazettePurchase') <p role="alert" class="text-sm text-site-red">{{ $message }}</p> @enderror
            @else
                <p role="alert" class="text-sm text-site-red">{{ __('website.gazette.purchase.verification_unavailable') }}</p>
            @endif
            <div class="grid gap-3 sm:grid-cols-2">
                <button type="submit" @disabled(! GazetteVerification::configured()) class="min-h-12 cursor-pointer rounded-[10px] bg-site-red px-4 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">{{ __('website.gazette.purchase.submit') }}</button>
                <button type="button" x-on:click="$refs.purchase.close()" class="inline-flex min-h-12 cursor-pointer items-center justify-center rounded-[10px] border border-site-red px-4 font-semibold text-site-red hover:bg-site-red/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">{{ __('website.gazette.purchase.cancel') }}</button>
            </div>
        </form>
    </dialog>
</div>
