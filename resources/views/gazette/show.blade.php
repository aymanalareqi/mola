@use(App\Support\PublicUrl)
@use(Illuminate\Support\Facades\Storage)

@php
    $receipt = session('gazette_purchase_receipt');
    $showReceipt = ($receipt['issue_id'] ?? null) === $issue->getKey();
@endphp

<x-site.layout :title="$issue->title">
    <div class="site-container py-9">
        <x-site.page-heading class="site-page-heading--gazette site-page-heading--gazette-detail">
            <x-slot:breadcrumb>
                <a href="{{ PublicUrl::route('gazette.about') }}" class="rounded hover:underline focus-visible:outline-2 focus-visible:outline-site-red">{{ __('website.gazette.breadcrumb') }}</a>
                <span aria-hidden="true"> / </span>
                <a href="{{ PublicUrl::route('gazette.index') }}" class="rounded hover:underline focus-visible:outline-2 focus-visible:outline-site-red">{{ __('website.gazette.archive') }}</a>
                <span aria-hidden="true"> / </span>
                <span aria-current="page" class="font-semibold text-site-ink">{{ __('website.gazette.issue_details') }}</span>
            </x-slot:breadcrumb>
            {{ $issue->title }}
            <x-slot:description>
                <span class="font-medium text-[#b52630]">{{ __('website.gazette.issue_number', ['number' => $issue->issue_number]) }}</span>
            </x-slot:description>
            @if ($methods->isNotEmpty())
                <x-slot:actions>
                    <x-site.gazette.purchase-dialog :$issue :$methods :open="! $showReceipt && ($openPurchase || $errors->gazettePurchase->any())" />
                </x-slot:actions>
            @endif
        </x-site.page-heading>

        @if ($issue->cover_path)
            <img src="{{ Storage::url($issue->cover_path) }}" alt="" fetchpriority="high" class="mx-auto mt-8 h-auto max-h-[500px] max-w-full rounded-2xl object-contain sm:max-w-[min(100%,900px)]">
        @endif

        <article class="mt-6 rounded-2xl bg-white p-4 shadow-sm">
            <time datetime="{{ $issue->published_on->toDateString() }}" class="text-sm font-medium text-site-red">{{ __('website.gazette.publication_date', ['date' => $issue->published_on->format('Y/m/d')]) }}</time>
            <h2 class="mt-2.5 text-xl font-bold text-site-night">{{ $issue->title }}</h2>

            @if ($issue->description)
                <p class="mt-1.5 leading-7 wrap-break-word whitespace-pre-line text-site-muted">{{ $issue->description }}</p>
            @endif

            @if ($methods->isEmpty() && $errors->gazettePurchase->any())
                <p role="alert" class="mt-5 rounded-lg bg-site-paper p-3 text-site-red">{{ $errors->gazettePurchase->first() }}</p>
            @endif

            <x-site.share-links :url="$issue->publicUrl()" />
        </article>

        @if ($showReceipt)
            <x-site.gazette.purchase-receipt :receipt="$receipt" />
        @endif
    </div>
</x-site.layout>
