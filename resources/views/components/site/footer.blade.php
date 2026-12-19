@use(App\Support\PublicUrl)

@props(['siteName', 'description'])

@php
    $links = [
        'website.navigation.ministry_overview' => 'ministry.index',
        'website.navigation.legislation' => 'legislation.laws.index',
        'website.navigation.minister_message' => 'ministry.message',
        'website.navigation.sectors_departments' => 'ministry.departments',
        'website.navigation.organizational_structure' => 'ministry.organization',
        'website.navigation.legal_library' => 'legal-library.index',
        'website.navigation.media_center' => 'news.index',
        'website.navigation.press_releases' => 'press-releases.index',
        'website.navigation.official_gazette' => 'gazette.index',
        'website.navigation.publications' => 'publications.index',
        'website.navigation.contact_information' => 'contact.index',
    ];
    $groups = [
        'website.navigation.about_ministry' => ['website.navigation.ministry_overview', 'website.navigation.minister_message', 'website.navigation.sectors_departments', 'website.navigation.organizational_structure'],
        'website.navigation.legal_content' => ['website.navigation.legislation', 'website.navigation.official_gazette', 'website.navigation.legal_library', 'website.navigation.publications'],
        'website.navigation.contact_support' => ['website.navigation.contact_information', 'website.navigation.media_center', 'website.navigation.electronic_services', 'website.navigation.press_releases'],
    ];
@endphp

<footer class="site-footer bg-site-night text-white">
    <div class="site-container relative pt-12">
        <div class="grid gap-x-8 gap-y-9 pb-10 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr]">
            <div class="max-w-90">
                <a href="{{ route('home', ['locale' => app()->getLocale() === 'ar' ? null : app()->getLocale()]) }}" class="inline-block rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-gold">
                    <img src="{{ asset('images/mola/logo-dark.svg') }}" alt="{{ $siteName }}" class="h-11 w-auto">
                </a>
                <p class="mt-4 text-sm leading-7 text-site-on-dark">
                    {{ $description }}
                </p>
            </div>

            @foreach ($groups as $heading => $items)
                <section>
                    <h2 class="mb-3 font-bold">{{ __($heading) }}</h2>
                    <ul class="space-y-2 text-sm text-site-on-dark">
                        @foreach ($items as $item)
                            @if (isset($links[$item]))
                                <li><a href="{{ PublicUrl::route($links[$item]) }}" class="rounded hover:underline focus-visible:outline-2 focus-visible:outline-site-gold">{{ __($item) }}</a></li>
                            @else
                                <li>{{ __($item) }}</li>
                            @endif
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>

        <div class="border-t border-site-gold/60 py-4 text-center text-sm text-site-on-dark">
            {{ __('website.footer.copyright') }}
        </div>
    </div>
</footer>
