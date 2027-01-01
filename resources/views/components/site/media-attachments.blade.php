@props(['slides', 'videos', 'title', 'poster' => null])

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
                <x-site.video-player :title="$title.' — '.$clipLabel" :play-label="__('website.videos.play').' — '.$clipLabel"
                    :poster="$clip['poster'] ?? $poster"
                    :embed-url="$clip['embedUrl']" :stream-url="$clip['streamUrl']" class="aspect-[2/1] w-full" />
            </li>
        @endforeach
    </x-site.news-attachment-carousel>
@endif
