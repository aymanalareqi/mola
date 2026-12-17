@use(App\Support\PublicUrl)
@props(['issues'])

<section class="bg-white py-12 lg:py-18" aria-labelledby="home-gazette-title">
    <div class="site-container">
        <div class="flex flex-wrap items-center justify-between gap-x-5 gap-y-3">
            <h2 id="home-gazette-title" class="flex items-center gap-2.5 text-3xl font-bold text-site-night sm:text-[35px] sm:leading-[56px]">
                <span class="h-9.5 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                {{ __('website.navigation.official_gazette') }}
            </h2>
            <a href="{{ PublicUrl::route('gazette.index') }}" class="inline-flex min-h-11 items-center gap-2.5 rounded font-medium text-site-red hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red">
                {{ __('website.gazette.archive') }}
                <img src="{{ asset('images/mola/site/quick-links/arrow.svg') }}" alt="" width="24" height="24" class="ltr:rotate-180">
            </a>
        </div>
        <p class="mt-4 ps-4 text-site-muted">{{ __('website.gazette.intro') }}</p>
        <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($issues as $issue)
                <li class="min-w-0"><x-site.gazette-issue-card :issue="$issue" /></li>
            @endforeach
        </ul>
    </div>
</section>
