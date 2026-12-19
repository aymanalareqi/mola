@use(App\Support\PublicUrl)
@use(App\Support\YouTube)
@use(Illuminate\Support\Facades\Storage)

@props(['article'])

@php
    $slides = collect($article->news_images ?? [])->map(fn (string $path, int $index): array => [
        'url' => Storage::disk('uploads')->url($path),
        'alt' => __('website.photos.image').' '.($index + 1),
    ])->all();

    $videos = [];
    foreach ($article->news_videos ?? [] as $index => $clip) {
        $embedUrl = ($clip['video_source'] ?? null) === 'youtube' ? YouTube::embedUrl($clip['youtube_id'] ?? null) : null;
        $streamUrl = $article->newsVideoPath($index) !== null
            ? PublicUrl::route('news.video-stream', ['slug' => $article->slug, 'clip' => (string) $index])
            : null;

        if ($embedUrl || $streamUrl) {
            $videos[] = ['embedUrl' => $embedUrl, 'streamUrl' => $streamUrl];
        }
    }
@endphp

@if ($slides !== [])
    <x-site.photo-viewer :slides="$slides" :label="__('website.news.attached_images')">
        <x-site.news-attachment-carousel :count="count($slides)" :label="__('website.news.attached_images')">
            @foreach ($slides as $index => $slide)
                <li class="swiper-slide">
                    <a href="{{ $slide['url'] }}" @click="openPhoto($event, {{ $index }})" aria-haspopup="dialog"
                        class="block cursor-zoom-in overflow-hidden rounded-xl focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-site-red">
                        <img src="{{ $slide['url'] }}" alt="{{ __('website.photos.enlarge') }} — {{ $slide['alt'] }}"
                            loading="lazy" decoding="async" class="aspect-[3/2] w-full object-cover">
                    </a>
                </li>
            @endforeach
        </x-site.news-attachment-carousel>
    </x-site.photo-viewer>
@endif

@if ($videos !== [])
    <x-site.news-attachment-carousel :count="count($videos)" :label="__('website.news.attached_videos')" :single-preview="true">
        @foreach ($videos as $clip)
            <li class="swiper-slide">
                @php
                    $clipLabel = __('website.news.video_clip', ['number' => $loop->iteration]);
                @endphp
                <x-site.video-player :title="$article->title.' — '.$clipLabel" :play-label="__('website.videos.play').' — '.$clipLabel"
                    :poster="$article->cover_path ? Storage::url($article->cover_path) : null"
                    :embed-url="$clip['embedUrl']" :stream-url="$clip['streamUrl']" class="aspect-[2/1] w-full" />
            </li>
        @endforeach
    </x-site.news-attachment-carousel>
@endif
