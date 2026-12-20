@use(App\Support\PublicUrl)

<x-site.layout :title="__('website.navigation.official_gazette')">
    <div class="site-container pt-9 pb-[72px]">
        <x-site.page-heading class="site-page-heading--gazette">
            {{ __('website.navigation.official_gazette') }}
            <x-slot:description>{{ __('website.gazette.intro') }}</x-slot:description>
        </x-site.page-heading>

        <div class="mt-8 grid gap-[30px] lg:grid-cols-[264px_minmax(0,1fr)]">
            <x-site.gazette.sections active="about" />

            <article class="rounded-2xl border border-site-border bg-white px-5 py-8 shadow-sm sm:px-6 sm:py-[50px]">
                <img src="{{ asset('images/mola/site/gazette/about.webp') }}" alt="" width="700" height="400" fetchpriority="high"
                    class="mx-auto aspect-[7/4] w-full max-w-[700px] rounded-2xl object-cover">

                <div class="mt-6 space-y-3 leading-7">
                    <section>
                        <h2 class="text-xl font-bold leading-8 text-site-night">{{ __('website.gazette.about_title') }}</h2>
                        <p>{{ __('website.gazette.about_description') }}</p>
                        <p>{{ __('website.gazette.about_role') }}</p>
                    </section>
                    <section>
                        <h2 class="text-xl font-bold leading-8 text-site-night">{{ __('website.gazette.responsibilities') }}</h2>
                        <ul class="list-disc space-y-1 ps-6">
                            @foreach (['publication', 'documentation', 'preparation', 'archiving', 'access', 'awareness'] as $responsibility)
                                <li>
                                    <strong>{{ __('website.gazette.responsibility.'.$responsibility) }}</strong>
                                    {{ __('website.gazette.responsibility.'.$responsibility.'_description') }}
                                </li>
                            @endforeach
                        </ul>
                    </section>
                    <section>
                        <h2 class="text-xl font-bold leading-8 text-site-night">{{ __('website.gazette.goals') }}</h2>
                        <p>{{ __('website.gazette.goals_description') }}</p>
                    </section>
                </div>

                <x-site.share-links :url="PublicUrl::route('gazette.about')" />
            </article>
        </div>
    </div>
</x-site.layout>
