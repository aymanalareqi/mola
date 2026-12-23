@use(Illuminate\Support\Str)
@props(['messages'])

@php($hasCarousel = $messages->count() > 3)

<section class="relative isolate overflow-clip bg-white pt-12.5 pb-12 lg:pb-17.5" aria-labelledby="home-awareness-title"
    @if ($hasCarousel) data-awareness-carousel @endif>
    <img src="{{ asset('images/mola/site/home/awareness-notes.svg') }}" alt="" width="192" height="192" loading="lazy"
        class="pointer-events-none absolute -end-8.5 top-0 -z-10 hidden sm:block ltr:scale-x-[-1]">
    <div class="site-container">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 id="home-awareness-title" class="flex items-center gap-2.5 text-3xl font-bold text-site-night sm:text-[35px] sm:leading-[56px]">
                <span class="h-9.5 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                {{ __('website.home.awareness.title') }}
            </h2>
            @if ($hasCarousel)
                <div class="flex gap-2 sm:me-32">
                    <button type="button" data-awareness-prev aria-label="{{ __('website.awareness.previous') }}"
                        class="grid size-11 place-items-center rounded-full border border-site-border bg-white enabled:cursor-pointer enabled:hover:bg-site-red/10 focus-visible:outline-2 focus-visible:outline-site-red disabled:opacity-40">
                        <x-site.icon name="icons/chevron-left" class="h-[13.5px] w-[7.293px] text-site-red rtl:rotate-180" />
                    </button>
                    <button type="button" data-awareness-next aria-label="{{ __('website.awareness.next') }}"
                        class="grid size-11 place-items-center rounded-full border border-site-border bg-white enabled:cursor-pointer enabled:hover:bg-site-red/10 focus-visible:outline-2 focus-visible:outline-site-red disabled:opacity-40">
                        <x-site.icon name="icons/chevron-left" class="h-[13.5px] w-[7.293px] text-site-red ltr:rotate-180" />
                    </button>
                </div>
            @endif
        </div>
        <p class="mt-4 ps-4 text-site-muted">{{ __('website.home.awareness.description') }}</p>

        <div data-card-reveal @class(['mt-8 min-w-0 lg:mt-11.75', 'swiper' => $hasCarousel])>
            <ul @class(['swiper-wrapper' => $hasCarousel, 'grid gap-6 lg:grid-cols-3' => ! $hasCarousel])>
                @foreach ($messages as $message)
                    <li @class([
                        'group flex min-w-0 flex-col rounded-2xl bg-[#f2f1ee] p-6 text-site-night hover:bg-site-night hover:text-site-paper focus-within:bg-site-night focus-within:text-site-paper motion-safe:transition-colors',
                        'swiper-slide h-auto!' => $hasCarousel,
                    ])>
                        <div class="mb-4 h-1 w-10 rounded-sm bg-site-red group-hover:bg-site-gold group-focus-within:bg-site-gold motion-safe:transition-colors" aria-hidden="true"></div>
                        <h3 class="text-2xl leading-[38px] font-bold wrap-break-word">{{ $message->title }}</h3>
                        <p class="mt-1.5 wrap-break-word text-site-muted group-hover:text-site-on-dark group-focus-within:text-site-on-dark motion-safe:transition-colors">{{ $message->summary ?: Str::limit($message->body, 180) }}</p>
                        <div class="mt-auto pt-[17px]">
                            <div class="border-t border-site-border pt-4 text-center group-hover:border-[#555154] group-focus-within:border-[#555154] motion-safe:transition-colors">
                                <a href="{{ $message->publicUrl() }}" aria-label="{{ __('website.home.view_details_for', ['title' => $message->title]) }}"
                                    class="inline-flex min-h-11 items-center justify-center rounded font-semibold text-site-red hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-gold group-hover:text-site-gold group-focus-within:text-site-gold motion-safe:transition-colors">
                                    {{ __('website.home.view_details') }}
                                </a>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
