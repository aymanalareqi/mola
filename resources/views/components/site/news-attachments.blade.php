@use(App\Support\PublicUrl)
@use(App\Support\YouTube)
@use(Illuminate\Support\Facades\Storage)

@props(['article'])

@if ($article->news_images)
    @php
        $slides = collect($article->news_images)->map(fn (string $path, int $index): array => [
            'url' => Storage::disk('uploads')->url($path),
            'alt' => __('website.photos.image').' '.($index + 1),
        ])->all();
    @endphp
    <x-site.photo-viewer :slides="$slides" :label="__('website.news.attached_images')">
        <ul class="mt-8 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
            @foreach ($slides as $index => $slide)
                <li>
                    <a href="{{ $slide['url'] }}" @click="openPhoto($event, {{ $index }})" aria-haspopup="dialog"
                        class="block cursor-zoom-in overflow-hidden rounded-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
                        <img src="{{ $slide['url'] }}" alt="{{ __('website.photos.enlarge') }} — {{ $slide['alt'] }}"
                            loading="lazy" decoding="async" class="aspect-[3/2] w-full object-cover">
                    </a>
                </li>
            @endforeach
        </ul>
    </x-site.photo-viewer>
@endif

@foreach ($article->news_videos ?? [] as $index => $clip)
    @php
        $embedUrl = ($clip['video_source'] ?? null) === 'youtube' ? YouTube::embedUrl($clip['youtube_id'] ?? null) : null;
        $streamUrl = $article->newsVideoPath($index) !== null
            ? PublicUrl::route('news.video-stream', ['slug' => $article->slug, 'clip' => (string) $index])
            : null;
    @endphp
    @if ($embedUrl || $streamUrl)
        @php
            $clipLabel = __('website.news.video_clip', ['number' => $loop->iteration]);
        @endphp
        <x-site.video-player :title="$article->title.' — '.$clipLabel" :play-label="__('website.videos.play').' — '.$clipLabel"
            :poster="$article->cover_path ? Storage::url($article->cover_path) : null" :embed-url="$embedUrl" :stream-url="$streamUrl"
            class="mx-auto mt-8 aspect-video w-full max-w-[691px]" />
    @endif
@endforeach
