@use(App\Support\PublicUrl)
@use(Illuminate\Support\Facades\Storage)
@props(['publications'])

<section class="bg-[#f2f1ee] py-8 sm:pt-12.5 sm:pb-12 lg:pb-17.5" aria-labelledby="home-publications-title">
    <div class="site-container">
        <div class="flex flex-wrap items-center justify-between gap-x-5 gap-y-3">
            <h2 id="home-publications-title" class="flex items-center gap-2.5 text-3xl font-bold text-site-night sm:text-[35px] sm:leading-[56px]">
                <span class="h-9.5 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
                {{ __('website.home.publications.title') }}
            </h2>
            <a href="{{ PublicUrl::route('publications.index') }}" class="inline-flex min-h-11 items-center gap-2.5 rounded font-medium text-site-red hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red">
                {{ __('website.home.publications.all') }}
                <img src="{{ asset('images/mola/site/home/publications-arrow.svg') }}" alt="" width="24" height="24" class="ltr:rotate-180">
            </a>
        </div>
        <p class="mt-4 ps-4 text-site-muted">{{ __('website.home.publications.description') }}</p>

        <ul class="mt-8 grid gap-6 sm:mt-10 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($publications as $publication)
                <li class="min-w-0">
                    <a href="{{ PublicUrl::route($publication->type->routeName(), ['item' => $publication->slug]) }}"
                        class="flex h-full min-w-0 xl:min-h-[319px] flex-col gap-3 rounded-2xl bg-white p-4 transition-shadow hover:shadow-[0_8px_10px_#2b1f1720] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red sm:gap-5 sm:p-5 xl:p-6.5">
                        <div class="flex min-w-0 flex-1 items-center gap-3 sm:flex-wrap sm:gap-4 xl:gap-6">
                            @if ($publication->cover_path)
                                <div class="relative isolate mx-auto grid h-25 w-19 max-w-full shrink-0 place-items-center sm:h-50 sm:w-[158px]">
                                    <img src="{{ asset('images/mola/site/home/publication-backing.svg') }}" alt="" width="154" height="193" loading="lazy" class="absolute -z-10 max-h-full max-w-full self-end ltr:scale-x-[-1]">
                                    <img src="{{ Storage::disk('uploads')->url($publication->cover_path) }}" alt="" width="140" height="187" loading="lazy" class="h-23 max-w-full rounded object-contain sm:h-[187px]">
                                </div>
                            @endif
                            <div class="min-w-0 flex-1 wrap-break-word sm:flex-[1_0_8rem]">
                                <p class="text-sm leading-[22px] font-medium text-site-red">{{ $publication->type->publicLabel() }}</p>
                                <h3 class="mt-1.5 text-base leading-6 font-bold text-site-night sm:mt-2.5 sm:text-xl sm:leading-8">{{ $publication->title }}</h3>
                                @if (filled($publication->summary))
                                    <p class="mt-1.5 line-clamp-2 text-sm leading-[22px] text-site-muted sm:line-clamp-3">{{ $publication->summary }}</p>
                                @endif
                            </div>
                        </div>
                        <span class="block border-t border-site-border pt-3 text-center font-semibold text-site-red sm:pt-4">{{ __('website.home.view_details') }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
