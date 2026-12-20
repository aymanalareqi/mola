@props(['issue', 'purchasable' => false])

<article class="min-w-0 rounded-2xl border border-site-border bg-white p-5 sm:p-[26px]">
    <span class="inline-flex min-h-[43px] items-center rounded-xl border border-[#b52630]/35 bg-[#f2d9dc] px-4 text-sm font-semibold text-site-red">
        {{ __('website.gazette.issue_number', ['number' => $issue->issue_number]) }}
    </span>
    <h3 class="mt-4 text-xl leading-8 font-bold wrap-break-word text-site-night">
        <a href="{{ $issue->publicUrl() }}" class="rounded-sm hover:text-site-red focus-visible:outline-2 focus-visible:outline-site-red">{{ $issue->title }}</a>
    </h3>
    <div class="mt-2.5 flex items-center gap-1.5 text-sm text-site-muted">
        <img src="{{ asset('images/mola/site/gazette/calendar.svg') }}" alt="" width="20" height="20">
        <time datetime="{{ $issue->published_on->toDateString() }}">{{ __('website.gazette.publication_date', ['date' => $issue->published_on->format('Y/m/d')]) }}</time>
    </div>
    <div class="mt-5 flex justify-end border-t border-site-border pt-5">
        <a href="{{ $issue->publicUrl().($purchasable ? '?purchase=1' : '') }}"
            aria-label="{{ $purchasable ? __('website.gazette.purchase.for_issue', ['title' => $issue->title]) : __('website.gazette.issue_details_for', ['title' => $issue->title]) }}"
            class="inline-flex min-h-12 w-full items-center justify-center rounded-[10px] border border-site-red px-6 text-center font-medium text-site-red hover:bg-site-red hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red sm:w-[300px]">
            {{ $purchasable ? __('website.gazette.purchase.title') : __('website.gazette.issue_details') }}
        </a>
    </div>
</article>
