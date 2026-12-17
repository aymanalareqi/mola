@use(App\Support\PublicUrl)
@use(Illuminate\Support\Facades\Storage)

<x-site.layout :title="$issue->title">
    <div class="site-container py-9">
        <x-site.page-heading>
            <x-slot:breadcrumb>
                <a href="{{ PublicUrl::route('gazette.index') }}" class="rounded hover:underline focus-visible:outline-2 focus-visible:outline-site-red">{{ __('website.gazette.archive') }}</a>
                <span aria-hidden="true"> / </span>
                {{ __('website.gazette.issue_details') }}
            </x-slot:breadcrumb>
            {{ $issue->title }}
            <x-slot:description>
                <span class="font-medium text-site-red">{{ __('website.gazette.issue_number', ['number' => $issue->issue_number]) }}</span>
            </x-slot:description>
        </x-site.page-heading>

        @if ($issue->cover_path)
            <img src="{{ Storage::url($issue->cover_path) }}" alt="" fetchpriority="high" class="mx-auto mt-8 h-auto max-h-[497px] w-auto max-w-[min(100%,894px)] rounded-2xl object-contain">
        @endif

        <article class="mt-6 rounded-2xl bg-white p-5 shadow-sm sm:p-8">
            <time datetime="{{ $issue->published_on->toDateString() }}" class="text-sm font-medium text-site-red">{{ __('website.gazette.publication_date', ['date' => $issue->published_on->format('Y/m/d')]) }}</time>

            @if ($issue->description)
                <p class="mt-3 leading-[1.85] wrap-break-word whitespace-pre-line text-site-muted">{{ $issue->description }}</p>
            @endif

            <x-site.share-links :url="$issue->publicUrl()" />
        </article>
    </div>
</x-site.layout>
