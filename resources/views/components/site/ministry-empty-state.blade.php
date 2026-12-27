@props(['message' => null])

<p class="grid min-h-[106px] place-items-center rounded-2xl border border-site-border bg-white px-5 py-[34px] text-center text-2xl leading-9 font-semibold wrap-anywhere text-site-night sm:px-[34px]">
    {{ filled($message) ? $message : __('website.ministry.empty') }}
</p>
