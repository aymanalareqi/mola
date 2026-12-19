@props(['messages'])

<section class="relative isolate overflow-clip bg-white pt-12.5 pb-12 lg:pb-17.5" aria-labelledby="home-awareness-title">
    <img src="{{ asset('images/mola/site/home/awareness-notes.svg') }}" alt="" width="192" height="192" loading="lazy"
        class="pointer-events-none absolute -end-8.5 top-0 -z-10 hidden sm:block ltr:scale-x-[-1]">
    <div class="site-container">
        <h2 id="home-awareness-title" class="flex items-center gap-2.5 text-3xl font-bold text-site-night sm:text-[35px] sm:leading-[56px]">
            <span class="h-9.5 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
            {{ __('website.home.awareness.title') }}
        </h2>
        <p class="mt-4 ps-4 text-site-muted">{{ __('website.home.awareness.description') }}</p>

        <ul class="mt-8 grid gap-6 lg:mt-11.75 lg:grid-cols-3">
            @foreach ($messages as $message)
                <li class="group flex min-w-0 flex-col rounded-2xl bg-[#f2f1ee] p-6 text-site-night hover:bg-site-night hover:text-site-paper focus-within:bg-site-night focus-within:text-site-paper motion-safe:transition-colors">
                    <div class="mb-4 h-1 w-10 rounded-sm bg-site-red group-hover:bg-site-gold group-focus-within:bg-site-gold motion-safe:transition-colors" aria-hidden="true"></div>
                    <h3 class="text-2xl leading-[38px] font-bold wrap-break-word">{{ $message['title'] }}</h3>
                    <p class="mt-1.5 wrap-break-word text-site-muted group-hover:text-site-on-dark group-focus-within:text-site-on-dark motion-safe:transition-colors">{{ $message['description'] }}</p>
                    @if ($message['url'])
                        <div class="mt-auto pt-5">
                            <div class="border-t border-site-border pt-4 text-center group-hover:border-[#555154] group-focus-within:border-[#555154] motion-safe:transition-colors">
                                <a href="{{ $message['url'] }}" aria-label="{{ __('website.home.view_details_for', ['title' => $message['title']]) }}"
                                    class="inline-flex min-h-11 items-center justify-center rounded font-semibold text-site-red hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-gold group-hover:text-site-gold group-focus-within:text-site-gold motion-safe:transition-colors">
                                    {{ __('website.home.view_details') }}
                                </a>
                            </div>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</section>
