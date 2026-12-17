@use(Illuminate\Support\Facades\Storage)
@props(['issue'])

<article class="flex h-full min-w-0 flex-col rounded-[14px] border border-site-border bg-white p-4 sm:p-5">
    @if ($issue->cover_path)
        <div class="relative mx-auto mb-4 grid h-50 w-full max-w-[158px] place-items-center">
            <img src="{{ asset('images/mola/site/gazette/cover-backing.svg') }}" alt="" loading="lazy" class="absolute max-h-full max-w-full">
            <img src="{{ Storage::url($issue->cover_path) }}" alt="" loading="lazy" class="relative h-[187px] w-full max-w-35 object-contain">
        </div>
    @endif
    <span class="text-sm leading-[22px] font-semibold text-site-red">
        {{ __('website.gazette.issue_number', ['number' => $issue->issue_number]) }}
    </span>
    <h3 class="mt-1.5 text-xl leading-8 font-bold wrap-break-word text-site-night">{{ $issue->title }}</h3>
    <div class="mt-1 flex items-center gap-1.5 text-sm text-site-muted">
        <img src="{{ asset('images/mola/site/gazette/calendar.svg') }}" alt="">
        <time datetime="{{ $issue->published_on->toDateString() }}">{{ __('website.gazette.publication_date', ['date' => $issue->published_on->format('Y/m/d')]) }}</time>
    </div>
    <div class="mt-auto flex justify-end pt-5">
        <div class="flex w-full justify-end border-t border-site-border pt-4">
            <a href="{{ $issue->publicUrl() }}" aria-label="{{ __('website.gazette.issue_details_for', ['title' => $issue->title]) }}" class="inline-flex min-h-12 w-full items-center justify-center rounded-lg border border-site-red px-5 text-center font-medium text-site-red hover:bg-site-red hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red">
                {{ __('website.gazette.issue_details') }}
            </a>
        </div>
    </div>
</article>
