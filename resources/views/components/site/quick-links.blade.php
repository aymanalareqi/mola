@props(['links'])

<section class="bg-white py-8 sm:py-12.5" aria-labelledby="quick-links-title">
    <div class="site-container">
        <h2 id="quick-links-title" class="flex items-center gap-2.5 text-3xl leading-tight font-bold text-site-night sm:text-[35px] sm:leading-[56px]">
            <span class="h-9.5 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
            {{ __('website.home.quick_links') }}
        </h2>

        <ul class="mt-8 grid gap-6 sm:mt-12.5 sm:grid-cols-2 lg:grid-cols-4 min-[1440px]:ms-1">
            @foreach ($links as $link)
                @php($tag = $link['url'] ? 'a' : 'div')

                <li>
                    <{{ $tag }}
                        @if ($link['url']) href="{{ $link['url'] }}" @endif
                        @class([
                            'group grid h-full min-h-58 grid-rows-[48px_1fr_24px] gap-4 rounded-2xl bg-site-paper px-6 py-4 text-site-night motion-safe:transition-colors hover:bg-site-night hover:text-[#f2f1ee]',
                            'focus-visible:bg-site-night focus-visible:text-[#f2f1ee] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red' => $link['url'],
                        ])
                    >
                        <span
                            aria-hidden="true"
                            class="size-12 bg-site-red mask-(--quick-link-mask) mask-contain mask-center mask-no-repeat motion-safe:transition-colors group-hover:bg-site-gold group-focus-visible:bg-site-gold"
                            style="--quick-link-mask: url('{{ $link['iconUrl'] }}')"
                        ></span>

                        <div class="space-y-2.5">
                            <h3 class="text-[22px] leading-[34px] font-semibold wrap-break-word">{{ $link['title'] }}</h3>
                            @if ($link['description'])
                                <p class="text-base leading-6 wrap-break-word text-site-muted motion-safe:transition-colors group-hover:text-white group-focus-visible:text-white">{{ $link['description'] }}</p>
                            @endif
                        </div>

                        <span class="flex h-6 shrink-0 justify-end" aria-hidden="true">
                            @if ($link['url'])
                                <span
                                    class="size-6 bg-site-red mask-(--quick-link-mask) mask-contain mask-center mask-no-repeat motion-safe:transition-colors group-hover:bg-site-gold group-focus-visible:bg-site-gold ltr:rotate-180"
                                    style="--quick-link-mask: url('{{ asset('images/mola/site/quick-links/arrow.svg') }}')"
                                ></span>
                            @endif
                        </span>
                    </{{ $tag }}>
                </li>
            @endforeach
        </ul>
    </div>
</section>
