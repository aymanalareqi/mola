@props(['receipt'])

<dialog id="gazette-purchase-receipt" x-data x-init="$nextTick(() => $el.showModal())"
    x-on:click.self="$el.close()" x-on:close="document.getElementById('gazette-purchase-opener')?.focus({ preventScroll: true })"
    aria-labelledby="gazette-receipt-title" aria-describedby="gazette-receipt-description"
    class="site-gazette-dialog fixed inset-0 m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-[600px] overflow-y-auto overscroll-contain rounded-[14px] bg-white text-site-ink shadow-sm backdrop:bg-black/40">
    <div class="relative flex flex-col items-center gap-5 p-5 text-center sm:p-6">
        <button type="button" x-on:click="$el.closest('dialog').close()" autofocus aria-label="{{ __('website.gazette.purchase.close') }}"
            class="absolute end-2 top-2 grid size-12 cursor-pointer place-items-center rounded-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red sm:end-3 sm:top-3">
            <img src="{{ asset('images/mola/site/gazette/purchase/close.svg') }}" alt="" width="24" height="24">
        </button>

        <div class="relative size-[70px] shrink-0 motion-safe:animate-[gazette-receipt-bounce_460ms_both]" aria-hidden="true">
            <img src="{{ asset('images/mola/site/gazette/purchase/received-base.svg') }}" alt="" class="absolute inset-[0.15%_0.07%_0_0.07%]">
            <img src="{{ asset('images/mola/site/gazette/purchase/received-highlight.svg') }}" alt="" class="absolute inset-[0_20.97%_14.36%_0.11%]">
            <img src="{{ asset('images/mola/site/gazette/purchase/received-check.svg') }}" alt="" class="absolute inset-[22.26%_18.17%_22.17%_21.21%] motion-safe:animate-[gazette-receipt-check_360ms_both]">
        </div>

        <div class="grid gap-2.5">
            <h2 id="gazette-receipt-title" class="text-xl font-semibold">{{ __('website.gazette.purchase.received') }}</h2>
            <p id="gazette-receipt-description" class="mx-auto max-w-sm font-medium text-site-muted">{{ __('website.gazette.purchase.received_description') }}</p>
        </div>

        <dl class="grid w-full gap-2 rounded-lg bg-site-paper px-4 py-2.5">
            <div class="grid gap-1">
                <dt class="text-sm font-medium text-site-muted">{{ __('website.gazette.purchase.receipt_email') }}</dt>
                <dd class="font-semibold wrap-anywhere text-site-red"><bdi dir="ltr">{{ $receipt['email'] }}</bdi></dd>
            </div>
            <div class="flex flex-wrap justify-center gap-x-2 text-sm text-site-muted">
                <dt>{{ __('website.gazette.purchase.reference') }}</dt>
                <dd class="wrap-anywhere"><bdi>{{ $receipt['reference'] }}</bdi></dd>
            </div>
        </dl>
    </div>
</dialog>
