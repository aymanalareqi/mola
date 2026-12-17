@use(App\Mason\MinistrySection)
@use(App\Mason\Ministry\VideoSection)
@use(Illuminate\Support\Facades\Storage)

@php
    $title = MinistrySection::localized($settings['title'] ?? null);
    $body = MinistrySection::localized($settings['body'] ?? null);
    $items = is_array($settings['items'] ?? null) ? array_filter($settings['items'], 'is_array') : [];
    $mediaUrl = static fn (mixed $path): ?string => is_string($path) && str_starts_with($path, 'content-pages/') ? Storage::url($path) : null;
    $image = $mediaUrl($settings['image'] ?? null);
    $video = $mediaUrl($settings['video'] ?? null);
    $videoSource = $settings['video_source'] ?? 'upload';
    $lines = static fn (string $text): array => array_filter(preg_split('/\R/u', $text) ?: [], fn ($line) => trim($line) !== '');
@endphp

@if (in_array($layout, ['vision', 'mission'], true))
    <section @class(['grid min-w-0 overflow-hidden rounded-2xl', 'sm:grid-cols-2' => $image, 'bg-[#fcf0db]' => $layout === 'mission', 'bg-[#f2f1ee]' => $layout === 'vision'])>
        @if ($image)
            <div @class(['relative aspect-[1.6] min-w-0 sm:aspect-auto sm:min-h-[327px]', 'sm:order-last' => $layout === 'mission'])>
                <img src="{{ $image }}" alt="" loading="lazy" @class(['absolute inset-0 size-full object-cover', 'object-[center_36%]' => $layout === 'mission'])>
            </div>
        @endif
        <div class="self-center p-6 lg:p-8">
            <h2 @class(['text-3xl leading-tight font-bold sm:text-[36px]', 'text-[#946923]' => $layout === 'mission', 'text-site-red' => $layout === 'vision'])>{{ $title }}</h2>
            <p class="mt-4 text-lg leading-8 font-semibold wrap-break-word whitespace-pre-line text-site-night sm:text-xl sm:leading-[34px]">{{ $body }}</p>
        </div>
    </section>
@elseif ($layout === 'video')
    @if ($videoSource === 'youtube' && ($embedUrl = VideoSection::youtubeEmbedUrl($settings['youtube_id'] ?? null)))
        <iframe src="{{ $embedUrl }}" title="{{ $title }}" loading="lazy" allowfullscreen
            referrerpolicy="strict-origin-when-cross-origin"
            class="mx-auto block aspect-video min-h-[200px] w-full max-w-[990px] rounded-2xl bg-site-night"></iframe>
    @elseif ($videoSource === 'upload' && $video)
        <video aria-label="{{ $title }}" controls playsinline preload="none" src="{{ $video }}" @if ($image) poster="{{ $image }}" @endif class="mx-auto aspect-video w-full max-w-[990px] rounded-2xl bg-site-night"></video>
    @elseif ($image)
        <img src="{{ $image }}" alt="{{ $title }}" loading="lazy" class="mx-auto aspect-video w-full max-w-[990px] rounded-2xl object-cover">
    @endif
@elseif ($layout === 'empty')
    <p class="rounded-2xl border border-site-border bg-white p-8 text-center text-2xl font-semibold text-site-night">{{ $title }}</p>
@elseif ($layout === 'gallery')
    <section aria-label="{{ $title }}" class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        @foreach ((array) ($settings['photos'] ?? []) as $photo)
            @if ($url = $mediaUrl($photo))
                <a href="{{ $url }}" class="group overflow-hidden rounded-lg focus-visible:outline-2 focus-visible:outline-site-red">
                    <img src="{{ $url }}" alt="{{ $title }} {{ $loop->iteration }}" loading="lazy" class="aspect-[1.55] w-full object-cover">
                </a>
            @endif
        @endforeach
    </section>
@else
    <section @class([
        'min-w-0',
        'rounded-2xl border border-site-border p-5 sm:p-[34px]' => ! ($inMessageCard && $layout === 'portrait'),
        'bg-white' => in_array($layout, ['organization', 'numbered'], true),
        'bg-site-paper' => ! in_array($layout, ['organization', 'numbered'], true) && ! ($inMessageCard && $layout === 'portrait'),
    ])>
        <h2 class="mb-8 flex items-center gap-3 border-b border-site-border pb-5 text-2xl font-semibold text-site-night">
            <span class="h-7 w-1.25 shrink-0 rounded-sm bg-site-red" aria-hidden="true"></span>
            {{ $title }}
        </h2>
        @switch($layout)
            @case('values')
                <ul class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($items as $item)
                        @php($icon = $mediaUrl($item['icon_path'] ?? null))
                        <li class="min-w-0 rounded-[10px] bg-white px-4 py-4 text-center">
                            @if ($icon)
                                <span class="mx-auto mb-4 grid size-12.5 place-items-center rounded-[13px] bg-[#30343a]">
                                    <img src="{{ $icon }}" alt="">
                                </span>
                            @endif
                            <h3 class="text-lg font-semibold wrap-break-word text-site-night">{{ MinistrySection::localized($item['title'] ?? null) }}</h3>
                            <p class="mt-1 text-sm leading-[22px] wrap-break-word text-site-muted">{{ MinistrySection::localized($item['body'] ?? null) }}</p>
                        </li>
                    @endforeach
                </ul>
                @break
            @case('numbered')
                <ol class="grid gap-4">
                    @foreach ($lines($body) as $line)
                        <li class="flex items-start gap-4 text-lg leading-8">
                            <span class="grid min-h-9 min-w-8 shrink-0 place-items-center rounded-lg bg-[#ede2cd] font-semibold text-site-red" aria-hidden="true">{{ $loop->iteration }}</span>
                            <span class="min-w-0 break-words">{{ $line }}</span>
                        </li>
                    @endforeach
                </ol>
                @break
            @case('organization')
                @php($leaders = $lines($body))
                <div class="text-center">
                    @if (count($leaders) > 0)
                        <p class="relative mx-auto mb-10 max-w-64 rounded-xl bg-site-red px-8 py-4 text-2xl font-bold text-white after:absolute after:start-1/2 after:top-full after:h-7 after:w-px after:bg-site-gold">{{ $leaders[0] }}</p>
                    @endif
                    <ul class="relative mx-auto mb-12 grid max-w-3xl grid-cols-2 gap-4 before:absolute before:inset-x-1/4 before:-top-3 before:h-px before:bg-site-gold sm:gap-10">
                        @foreach (array_slice($leaders, 1) as $leader)
                            <li @class([
                                'relative rounded-xl bg-[#f2f1ee] px-3 py-4 font-semibold before:absolute before:start-1/2 before:-top-3 before:h-3 before:w-px before:bg-site-gold',
                                'after:absolute after:start-1/2 after:top-full after:h-12 after:w-px after:bg-site-gold' => $loop->first && $items !== [],
                            ])>{{ $leader }}</li>
                        @endforeach
                    </ul>
                    <ul class="relative grid gap-5 sm:grid-cols-2 xl:grid-cols-4 xl:before:absolute xl:before:inset-x-[12.5%] xl:before:top-0 xl:before:h-px xl:before:bg-site-gold">
                        @foreach ($items as $item)
                            <li class="relative min-w-0 border-t border-site-gold pt-4 xl:border-0 xl:pt-7 xl:before:absolute xl:before:start-1/2 xl:before:top-0 xl:before:h-4 xl:before:w-px xl:before:bg-site-gold">
                                <span class="font-semibold text-site-red">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3 class="mt-2 font-bold">{{ MinistrySection::localized($item['title'] ?? null) }}</h3>
                                <ul class="mt-4 grid gap-2 text-sm">
                                    @foreach ($lines(MinistrySection::localized($item['body'] ?? null)) as $unit)
                                        <li>{{ $unit }}</li>
                                    @endforeach
                                </ul>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @break
            @case('biography')
                @if ($body)
                    <p class="mb-6 text-lg leading-8 whitespace-pre-line">{{ $body }}</p>
                @endif
                @foreach ($items as $item)
                    <h3 class="mb-2 text-lg font-bold">{{ MinistrySection::localized($item['title'] ?? null) }}</h3>
                    <p class="mb-6 leading-8 wrap-break-word whitespace-pre-line">{{ MinistrySection::localized($item['body'] ?? null) }}</p>
                @endforeach
                @break
            @case('portrait')
                <div @class(['grid min-w-0 items-start gap-4', 'md:grid-cols-[minmax(0,31%)_minmax(0,1fr)]' => $image])>
                    @if ($image)
                        <figure class="relative mx-auto aspect-[310/387.67] w-full max-w-[310px] ltr:-scale-x-100">
                            <img src="{{ asset('images/mola/site/ministry/portrait-backing.svg') }}" alt="" class="absolute right-0 bottom-0 w-[93.03%]">
                            <div class="absolute top-0 left-0 w-[94.4%] mask-(--portrait-mask) mask-no-repeat [mask-size:100%_100%]"
                                style="--portrait-mask: url('{{ asset('images/mola/site/ministry/portrait-mask.svg') }}')">
                                <img src="{{ $image }}" alt="" loading="lazy" @class([
                                    'block aspect-[292.624/372] w-full object-cover',
                                    'rtl:-scale-x-100' => ($settings['image'] ?? null) === 'content-pages/ministry/minister.webp',
                                    'ltr:-scale-x-100' => ($settings['image'] ?? null) !== 'content-pages/ministry/minister.webp',
                                ])>
                            </div>
                        </figure>
                    @endif
                    <div class="min-w-0 space-y-3 text-lg leading-[1.8] font-medium wrap-break-word text-site-ink md:text-xl md:rtl:text-justify">
                        @foreach (preg_split('/(?:\R[ \t]*){2,}/u', $body, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $paragraph)
                            <p class="whitespace-pre-line">{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>
                @break
            @default
                <p class="text-lg leading-9 font-medium wrap-break-word whitespace-pre-line text-site-ink sm:text-xl sm:leading-10">{{ $body }}</p>
        @endswitch
    </section>
@endif
