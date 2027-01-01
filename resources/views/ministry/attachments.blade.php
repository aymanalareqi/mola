@use(App\Mason\Ministry\GallerySection)
@use(App\Mason\Ministry\VideoSection)
@use(App\Mason\MinistrySection)
@use(Illuminate\Support\Facades\Storage)

@php
    $slides = $videos = $covers = [];
    $url = static fn ($path) => is_string($path) && str_starts_with($path, 'content-pages/') ? Storage::url($path) : null;

    foreach ($media as $block) {
        $config = $block['attrs']['config'] ?? [];
        if ($block['attrs']['id'] === GallerySection::getId()) {
            foreach ((array) ($config['photos'] ?? []) as $photo) {
                if ($src = $url($photo)) {
                    $slides[] = ['url' => $src, 'alt' => __('website.photos.image').' '.(count($slides) + 1)];
                }
            }
            continue;
        }

        $source = $config['video_source'] ?? 'upload';
        $embedUrl = $source === 'youtube' ? VideoSection::youtubeEmbedUrl($config['youtube_id'] ?? null) : null;
        $streamUrl = $source === 'upload' ? $url($config['video'] ?? null) : null;
        $poster = $url($config['image'] ?? null);
        if ($embedUrl || $streamUrl) {
            $videos[] = compact('embedUrl', 'streamUrl', 'poster');
        } elseif ($poster) {
            $covers[] = ['url' => $poster, 'alt' => MinistrySection::localized($config['title'] ?? null) ?: $title];
        }
    }
@endphp

@foreach ($covers as $cover)
    <img src="{{ $cover['url'] }}" alt="{{ $cover['alt'] }}" loading="lazy" class="mx-auto aspect-video w-full max-w-[990px] rounded-2xl object-cover object-top">
@endforeach

<x-site.media-attachments :slides="$slides" :videos="$videos" :title="$title" />
