@use(App\Support\PublicUrl)
@use(App\Support\YouTube)
@use(Illuminate\Support\Facades\Storage)

@props(['article'])

@if ($article->news_images)
    <ul class="mt-8 grid grid-cols-2 gap-2.5 sm:grid-cols-4" aria-label="{{ __('website.news.attached_images') }}">
        @foreach ($article->news_images as $path)
            @php
                $imageUrl = Storage::disk('uploads')->url($path);
            @endphp
            <li>
                <a href="{{ $imageUrl }}" class="block overflow-hidden rounded-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
                    <img src="{{ $imageUrl }}" alt="{{ __('website.photos.image') }} {{ $loop->iteration }}"
                        loading="lazy" decoding="async" class="aspect-[3/2] w-full object-cover">
                </a>
            </li>
        @endforeach
    </ul>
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
