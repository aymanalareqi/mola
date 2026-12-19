@use(App\Support\PublicUrl)

@props(['siteName', 'settings'])

@php
    $socialLinks = $settings->socialLinks();
    $footerPlatforms = array_intersect(['youtube', 'instagram', 'facebook', 'telegram', 'linkedin', 'x'], array_keys($socialLinks));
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
        'website.navigation.electronic_services' => 'services.index',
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
                    {{ $settings->localized('footer_description') }}
                </p>

                <address class="mt-2 space-y-2 text-sm text-site-on-dark not-italic">
                    <p>{{ $settings->localized('address') }}</p>
                    <a href="mailto:{{ $settings->values['email'] }}" dir="ltr"
                        class="inline-block rounded underline underline-offset-2 hover:text-white focus-visible:outline-2 focus-visible:outline-site-gold">{{ $settings->values['email'] }}</a>
                    @if ($settings->values['phones'] !== [])
                        <ul class="flex flex-wrap gap-x-2 gap-y-1">
                            @foreach ($settings->values['phones'] as $number)
                                <li class="inline-flex items-center gap-2">
                                    @unless ($loop->first)<span aria-hidden="true">·</span>@endunless
                                    <a href="tel:{{ preg_replace('/[^+0-9]/', '', $number) }}" dir="ltr"
                                        class="rounded whitespace-nowrap hover:underline focus-visible:outline-2 focus-visible:outline-site-gold">{{ $number }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </address>

                @if ($footerPlatforms !== [])
                    <ul class="mt-2.5 flex flex-wrap gap-3" aria-label="{{ __('website.contact.social') }}">
                        @foreach ($footerPlatforms as $platform)
                            <li>
                                <a href="{{ $socialLinks[$platform]['url'] }}" target="_blank" rel="noopener noreferrer"
                                    aria-label="{{ $socialLinks[$platform]['name'] }}"
                                    class="grid size-9 place-items-center rounded-[10px] bg-site-muted/40 hover:bg-site-muted/65 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-gold">
                                    <img src="{{ asset('images/mola/site/footer/'.$platform.'.svg') }}" alt="">
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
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
