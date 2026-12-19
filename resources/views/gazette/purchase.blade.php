@use(App\Support\PublicUrl)
@php($oldValue = fn (string $key): string => is_scalar(old($key)) ? (string) old($key) : '')

<x-site.layout :title="__('website.gazette.purchase.title')">
    <div class="site-container py-8 sm:py-12">
        <section class="mx-auto max-w-[600px] rounded-[14px] border border-site-border bg-white p-5 shadow-sm sm:p-6" aria-labelledby="gazette-purchase-title">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-start gap-2.5">
                    <img src="{{ asset('images/mola/site/gazette/purchase/download.svg') }}" alt="" width="38" height="42" class="shrink-0">
                    <div>
                        <h1 id="gazette-purchase-title" class="text-xl font-semibold text-site-ink">{{ __('website.gazette.purchase.title') }}</h1>
                        <p class="mt-1 text-site-muted">{{ __('website.gazette.purchase.intro') }}</p>
                    </div>
                </div>
                <a href="{{ $issue->publicUrl() }}" aria-label="{{ __('website.gazette.purchase.cancel') }}" class="grid size-11 shrink-0 place-items-center rounded-lg focus-visible:outline-2 focus-visible:outline-site-red">
                    <img src="{{ asset('images/mola/site/gazette/purchase/close.svg') }}" alt="" width="24" height="24">
                </a>
            </div>

            <form method="post" action="{{ PublicUrl::route('gazette.purchase.store', ['slug' => $issue->slug]) }}"
                class="mt-5 grid gap-4" x-data="{ method: @js($oldValue('payment_method_id')) }">
                @csrf
                <input type="hidden" name="quote" value="{{ $issue->price }} {{ $issue->currency_code }}">
                @error('quote') <p role="alert" class="rounded-lg bg-site-paper p-3 text-site-red">{{ $message }}</p> @enderror
                <div class="grid gap-2">
                    <label for="buyer-name" class="font-semibold">{{ __('website.gazette.purchase.name') }} <span class="text-site-red" aria-hidden="true">*</span></label>
                    <input id="buyer-name" name="buyer_name" autocomplete="name" required maxlength="150" value="{{ $oldValue('buyer_name') }}"
                        class="min-h-12 rounded-[9px] border border-site-border px-4 focus-visible:outline-2 focus-visible:outline-site-red">
                    @error('buyer_name') <p role="alert" class="text-sm text-site-red">{{ $message }}</p> @enderror
                </div>
                <div class="grid gap-2">
                    <label for="buyer-email" class="font-semibold">{{ __('website.contact.email') }} <span class="text-site-red" aria-hidden="true">*</span></label>
                    <input id="buyer-email" name="buyer_email" type="email" dir="ltr" autocomplete="email" required maxlength="255" value="{{ $oldValue('buyer_email') }}"
                        class="min-h-12 rounded-[9px] border border-site-border px-4 focus-visible:outline-2 focus-visible:outline-site-red">
                    @error('buyer_email') <p role="alert" class="text-sm text-site-red">{{ $message }}</p> @enderror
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
                    <label for="payment-method" class="font-semibold">{{ __('website.gazette.purchase.method') }} <span class="text-site-red" aria-hidden="true">*</span></label>
                    <div class="relative">
                        <select id="payment-method" name="payment_method_id" x-model="method" required class="min-h-12 w-full appearance-none rounded-[9px] border border-site-border bg-white ps-4 pe-11 focus-visible:outline-2 focus-visible:outline-site-red">
                            <option value="">{{ __('website.gazette.purchase.choose_method') }}</option>
                            @foreach ($methods as $method)
                                <option value="{{ $method->id }}" @selected($oldValue('payment_method_id') === (string) $method->id)>{{ $method->name }}</option>
                            @endforeach
                        </select>
                        <img src="{{ asset('images/mola/site/gazette/purchase/expand.svg') }}" alt="" width="24" height="24" class="pointer-events-none absolute end-3 top-1/2 -translate-y-1/2">
                    </div>
                    @error('payment_method_id') <p role="alert" class="text-sm text-site-red">{{ $message }}</p> @enderror
                </div>
                @foreach ($methods as $method)
                    <div x-show="method === '{{ $method->id }}'" style="display: none" class="rounded-lg bg-site-paper p-4">
                        <p class="font-semibold">{{ __('website.gazette.purchase.instructions') }}</p>
                        <p class="mt-2 leading-7 wrap-break-word whitespace-pre-line text-site-muted">{{ $method->instructions }}</p>
                    </div>
                @endforeach
                <div class="grid gap-2">
                    <label for="transfer-reference" class="font-semibold">{{ __('website.gazette.purchase.transfer_reference') }} <span class="text-site-red" aria-hidden="true">*</span></label>
                    <input id="transfer-reference" name="transfer_reference" dir="auto" required maxlength="100" value="{{ $oldValue('transfer_reference') }}"
                        class="min-h-12 rounded-[9px] border border-site-border px-4 focus-visible:outline-2 focus-visible:outline-site-red">
                    @error('transfer_reference') <p role="alert" class="text-sm text-site-red">{{ $message }}</p> @enderror
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <button type="submit" class="min-h-12 cursor-pointer rounded-[10px] bg-site-red px-4 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">{{ __('website.gazette.purchase.submit') }}</button>
                    <a href="{{ $issue->publicUrl() }}" class="inline-flex min-h-12 items-center justify-center rounded-[10px] border border-site-red px-4 font-semibold text-site-red hover:bg-site-red/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">{{ __('website.gazette.purchase.cancel') }}</a>
                </div>
            </form>
        </section>
    </div>
</x-site.layout>
