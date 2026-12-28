@use(App\Support\MediaContent)
@props(['issue', 'methods', 'open' => false, 'showDetails' => false])

<article class="min-w-0 rounded-2xl border border-site-border bg-white p-5 sm:p-[26px]">
    <span class="inline-flex min-h-[43px] items-center rounded-xl border border-[#b52630]/35 bg-[#f2d9dc] px-4 text-sm font-semibold text-site-red">
        {{ __('website.gazette.issue_number', ['number' => $issue->issue_number]) }}
    </span>
    <h3 class="mt-4 text-xl leading-8 font-bold wrap-break-word text-site-night">
        {{ $issue->title }}
    </h3>
    <div class="mt-2.5 flex items-center gap-1.5 text-sm text-site-muted">
        <x-site.icon name="icons/calendar" class="size-5 text-site-muted" />
        <time datetime="{{ $issue->published_on->toDateString() }}">{{ __('website.gazette.publication_date', ['date' => $issue->published_on->format('Y/m/d')]) }}</time>
    </div>
    @if (filled($issue->description))
        <details class="mt-4" @if ($showDetails) open @endif>
            <summary class="w-fit cursor-pointer font-semibold text-site-red hover:underline focus-visible:outline-2 focus-visible:outline-offset-4"
                aria-label="{{ __('website.gazette.issue_details_for', ['title' => $issue->title]) }}">
                {{ __('website.gazette.issue_details') }}
            </summary>
            <div class="mt-3 leading-7 text-site-ink">{{ MediaContent::render($issue->description) }}</div>
        </details>
    @endif
    @if ($methods->isNotEmpty() && $issue->canBePurchased())
        <div class="mt-5 flex justify-end border-t border-site-border pt-5">
            <x-site.gazette.purchase-dialog :$issue :$methods :$open />
        </div>
    @elseif ($open && $errors->gazettePurchase->any())
        <p role="alert" class="mt-5 rounded-lg bg-site-paper p-3 text-site-red">{{ $errors->gazettePurchase->first() }}</p>
    @endif
</article>
