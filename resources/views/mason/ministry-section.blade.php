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
    <section data-card-reveal @class(['grid min-w-0 overflow-hidden rounded-2xl', 'sm:grid-cols-2' => $image, 'bg-[#fcf0db]' => $layout === 'mission', 'bg-[#f2f1ee]' => $layout === 'vision'])>
        @if ($image)
            <div @class(['relative aspect-[1.6] min-w-0 sm:aspect-auto sm:min-h-[328px]', 'sm:order-last' => $layout === 'mission'])>
                <img src="{{ $image }}" alt="" loading="lazy" @class([
                    'absolute inset-0 size-full object-cover brightness-80',
                    'object-[center_36%] rtl:-scale-x-100' => ($settings['image'] ?? null) === 'content-pages/ministry-overview/mission.webp',
                ])>
            </div>
        @endif
        <div class="self-center p-6 lg:p-8">
            <h2 @class(['text-3xl leading-tight font-bold sm:text-[38px]', 'text-site-gold' => $layout === 'mission', 'text-site-red' => $layout === 'vision'])>{{ $title }}</h2>
            <p class="mt-3.5 text-lg leading-8 font-semibold wrap-break-word whitespace-pre-line text-site-night sm:text-[22px]">{{ $body }}</p>
        </div>
    </section>
@elseif ($layout === 'video')
    @include('mason.ministry-video', ['embedUrl' => $videoSource === 'youtube' ? VideoSection::youtubeEmbedUrl($settings['youtube_id'] ?? null) : null])
@elseif ($layout === 'empty')
    <p class="grid min-h-[106px] place-items-center rounded-2xl border border-site-border bg-white p-6 text-center text-2xl font-semibold text-site-night">{{ $title }}</p>
@elseif ($layout === 'gallery')
    <section aria-label="{{ $title }}" class="grid grid-cols-2 gap-3 md:grid-cols-4"
        @if ($publicPage) x-data="{ photo: null }" @endif>
        @foreach ((array) ($settings['photos'] ?? []) as $photo)
            @if ($url = $mediaUrl($photo))
                <a data-card-reveal href="{{ $url }}" class="group overflow-hidden rounded-lg focus-visible:outline-2 focus-visible:outline-site-red"
                    @if ($publicPage)
                        aria-haspopup="dialog"
                        x-on:click.prevent="photo = { url: $el.href, alt: $el.querySelector('img').alt }; $refs.photoViewer.showModal()"
                    @endif>
                    <img src="{{ $url }}" alt="{{ $title }} {{ $loop->iteration }}" loading="lazy" class="aspect-[1.55] w-full object-cover">
                </a>
            @endif
        @endforeach
        @if ($publicPage)
            <dialog x-ref="photoViewer" x-on:click.self="$el.close()" x-on:close="photo = null" aria-label="{{ $title }}"
                class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-[819px] bg-transparent p-0 backdrop:bg-black/50">
                <div class="flex flex-col gap-3">
                    <form method="dialog" class="self-start">
                        <button type="submit" autofocus aria-label="{{ __('website.ministry.close_gallery') }}"
                            class="grid size-12 place-items-center rounded-full bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
                            <x-site.icon name="icons/gallery-close" class="size-6 text-[#070707]" />
                        </button>
                    </form>
                    <template x-if="photo">
                        <img x-bind:src="photo.url" x-bind:alt="photo.alt"
                            class="block max-h-[min(560px,calc(100dvh-8rem))] w-full rounded-xl object-contain">
                    </template>
                </div>
            </dialog>
        @endif
    </section>
@else
    <section @class([
        'min-w-0',
        'rounded-2xl border border-site-border p-5 sm:p-[34px]' => ! $inArticle,
        'bg-white' => ! $inArticle && in_array($layout, ['organization', 'departments', 'numbered'], true),
        'bg-site-paper' => ! $inArticle && ! in_array($layout, ['organization', 'departments', 'numbered'], true),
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
                        <li data-card-reveal class="min-w-0 rounded-[10px] bg-white px-4 py-4 text-center">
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
                <ol class="grid gap-3.5">
                    @foreach ($lines($body) as $line)
                        <li class="flex items-start gap-4 text-lg leading-[1.8] font-medium text-site-ink md:gap-7 md:text-xl">
                            <span class="relative isolate grid min-h-[42px] min-w-8 shrink-0 place-items-center text-2xl leading-none text-site-red before:absolute before:inset-0 before:-z-10 before:rounded-[9px] before:bg-[#ede2cd] rtl:before:skew-y-[-8deg] ltr:before:skew-y-[8deg]" aria-hidden="true">{{ $loop->iteration }}</span>
                            <span class="min-w-0 wrap-break-word md:rtl:text-justify">{{ $line }}</span>
                        </li>
                    @endforeach
                </ol>
                @break
            @case('departments')
                @include('mason.ministry-departments')
                @break
            @case('organization')
                @include('mason.ministry-organization', ['leaders' => array_values($lines($body))])
                @break
            @case('biography')
                <div class="space-y-7 text-lg leading-[1.8] font-medium text-site-ink md:text-xl md:rtl:text-justify">
                    @if ($body)
                        @php([$intro, $details] = array_pad(preg_split('/\R\s*\R/u', $body, 2) ?: [], 2, null))
                        <div class="space-y-3">
                            <p class="whitespace-pre-line {{ $details ? 'font-bold' : '' }}">{{ $intro }}</p>
                            @if ($details)
                                <p class="whitespace-pre-line">{{ $details }}</p>
                            @endif
                        </div>
                    @endif
                    @foreach ($items as $item)
                        <section>
                            <h3 class="mb-2 text-xl font-bold text-site-night">{{ MinistrySection::localized($item['title'] ?? null) }}</h3>
                            <p class="wrap-break-word whitespace-pre-line">{{ MinistrySection::localized($item['body'] ?? null) }}</p>
                        </section>
                    @endforeach
                </div>
                @break
            @case('portrait')
                <div @class(['grid min-w-0 items-start gap-4', 'md:grid-cols-[minmax(0,31%)_minmax(0,1fr)]' => $image])>
                    @if ($image)
                        <figure class="relative mx-auto aspect-[310/387.67] w-full max-w-[310px] ltr:-scale-x-100">
                            <span aria-hidden="true" class="site-portrait-backing absolute right-0 bottom-0 w-[93.03%] -scale-x-100 bg-[#ede2cd]"></span>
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
                <div class="space-y-4 text-lg leading-[1.8] font-medium wrap-break-word text-site-ink md:text-xl md:rtl:text-justify">
                    @foreach (preg_split('/(?:\R[ \t]*){2,}/u', $body, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $paragraph)
                        <p class="whitespace-pre-line">{{ $paragraph }}</p>
                    @endforeach
                </div>
        @endswitch
    </section>
@endif
