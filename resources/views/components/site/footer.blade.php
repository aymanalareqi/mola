
@props(['navigation', 'siteName', 'settings'])

@php
    $socialLinks = $settings->socialLinks();
    $footerPlatforms = array_intersect(['youtube', 'instagram', 'facebook', 'telegram', 'linkedin', 'x', 'whatsapp'], array_keys($socialLinks));
    $groups = $navigation->items($settings->values['footer_menu'], groups: true);
@endphp

<footer class="site-footer bg-site-night text-white">
    <div class="site-container relative pt-12.5">
        <div class="grid gap-x-8 gap-y-9 sm:grid-cols-2 pb-4 lg:grid-cols-[minmax(0,436px)_repeat(3,minmax(128px,auto))] lg:items-center lg:justify-between xl:grid-cols-[minmax(0,1fr)_repeat(3,128px)] xl:gap-x-[clamp(5rem,9vw,130px)]">
            <div class="max-w-[436px] lg:min-h-[236px]">
                <a href="{{ route('home', ['locale' => app()->getLocale() === 'ar' ? null : app()->getLocale()]) }}" class="rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-gold block w-fit">
                    <img src="{{ $settings->logoUrl('footer_logo') ?? asset('images/mola/logo-dark.svg') }}" alt="{{ $siteName }}" class="h-auto w-[205px]">
                </a>
                <p class="text-sm text-site-on-dark mt-2.5 leading-[21px]">
                    {{ $settings->localized('footer_description') }}
                </p>

                <address class="text-sm text-site-on-dark not-italic mt-[7px] space-y-[7px] leading-[21px]">
                    <p>{{ $settings->localized('address') }}</p>
                    <a href="mailto:{{ $settings->values['email'] }}" dir="ltr"
                        class="inline-block rounded underline underline-offset-2 hover:text-white focus-visible:outline-2 focus-visible:outline-site-gold">{{ $settings->values['email'] }}</a>
                    @if ($settings->values['phones'] !== [])
                        <ul class="flex flex-wrap gap-x-2 gap-y-1 leading-4">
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
                                    <span @class(['grid size-4 place-items-center', '-scale-y-100' => in_array($platform, ['instagram', 'linkedin', 'youtube'], true)])>
                                        @if ($platform === 'whatsapp')
                                            <x-site.icon name="contact/whatsapp" class="size-3.5 text-[#dedcd8]" />
                                        @else
                                            <img src="{{ asset('images/mola/site/footer/'.$platform.'.svg') }}" alt="">
                                        @endif
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            @foreach ($groups as $group)
                <section>
                    <h2 class="mb-2.5 text-xl leading-8 font-semibold">{{ $group['label'] }}</h2>
                    <ul class="text-site-on-dark space-y-2.5 text-base leading-6">
                        @foreach ($group['children'] as $item)
                            <li><a href="{{ $item['url'] }}" @if ($item['new_tab']) target="_blank" rel="noopener noreferrer" @endif
                                class="rounded hover:underline focus-visible:outline-2 focus-visible:outline-site-gold">{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>

        <div class="border-t border-site-gold/60 py-4 text-center text-sm text-site-on-dark leading-[22px]">
            {{ __('website.footer.copyright') }}
        </div>
    </div>
</footer>
