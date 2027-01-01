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

<x-site.media-attachments :slides="$slides" :videos="$videos" :title="$article->title"
    :poster="$article->cover_path ? Storage::url($article->cover_path) : null" />
