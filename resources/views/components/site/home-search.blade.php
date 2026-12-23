<section class="relative isolate overflow-hidden bg-white pt-9 pb-12 sm:pt-12.5 sm:pb-17.5" aria-labelledby="home-search-title">
    <div class="pointer-events-none absolute -end-[15px] top-0 hidden size-[142px] overflow-hidden opacity-20 sm:block" aria-hidden="true">
        <img src="{{ asset('images/mola/site/search/notebook.svg') }}" alt="" class="absolute top-[13px] left-[7px] max-w-none">
        <img src="{{ asset('images/mola/site/search/scales.svg') }}" alt="" class="absolute top-[45px] left-[45px] max-w-none">
    </div>

    <div class="site-container relative">
        <h2 id="home-search-title" class="flex items-center gap-2.5 text-3xl font-bold text-site-night sm:text-[35px] sm:leading-[56px]">
            <span class="h-9.5 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
            {{ __('website.search.heading') }}
        </h2>

        <x-site.public-search-form data-card-reveal :home="true" class="mt-6 sm:mt-10 sm:min-h-[210px]" />
    </div>
</section>
