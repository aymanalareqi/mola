@use(App\Support\SiteSettings)
@props(['indicators'])

<section class="bg-site-night py-12.5 text-white" aria-labelledby="home-indicators-title">
    <div class="site-container">
        <h2 id="home-indicators-title" class="flex items-center gap-2.5 text-3xl font-bold sm:text-[35px] sm:leading-[56px]">
            <span class="h-9.5 w-1.25 shrink-0 rounded-sm bg-site-gold" aria-hidden="true"></span>
            {{ __('website.home.indicators.title') }}
        </h2>
        <p class="mt-4 ps-4 text-site-on-dark">{{ __('website.home.indicators.description') }}</p>

        <p class="mt-9 text-center text-3xl font-bold sm:mt-12.5 sm:text-[42px] sm:leading-[68px]">
            {{ __('website.home.indicators.tagline') }}
        </p>
        <div class="mx-auto mt-5 h-1 w-2/3 max-w-71 rounded-sm bg-site-red" aria-hidden="true"></div>

        <dl class="mt-10 grid grid-cols-2 gap-y-8 sm:mt-12.5 lg:min-h-[219px] lg:grid-cols-4">
            @foreach ($indicators as $indicator)
                <div data-card-reveal @class([
                    'flex min-w-0 flex-col items-center justify-center px-4 py-3 text-center',
                    'border-s border-[#555154]' => $loop->index % 2 !== 0,
                    'lg:border-s lg:border-[#555154]' => $loop->index % 4 !== 0,
                ])>
                    <img src="{{ Storage::disk('uploads')->url($indicator['icon']) }}" alt="" class="size-12 object-contain" width="48" height="48" loading="lazy">
                    <dt class="order-last font-semibold sm:text-xl sm:leading-8 wrap-break-word">{{ SiteSettings::translation($indicator['label']) }}</dt>
                    <dd class="mt-6 text-4xl leading-tight font-bold tabular-nums sm:text-5xl xl:text-[55px] xl:leading-[76px]"><bdi data-home-count>{{ str_pad((string) $indicator['value'], 2, '0', STR_PAD_LEFT) }}</bdi></dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>
