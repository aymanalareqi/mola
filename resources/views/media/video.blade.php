@use(App\Support\PublicUrl)
@use(Illuminate\Support\Facades\Storage)

@php($poster = Storage::disk('uploads')->url($video->thumbnail_path))

<x-site.layout :seo-record="$video" :title="$video->title">
    <div class="site-container py-6 sm:py-9">
        <x-site.gallery-heading section="videos" :title="$video->title" />

        <article class="mx-auto mt-6 max-w-[990px] sm:mt-8">
            <x-site.gallery-description :entry="$video" :url="PublicUrl::route('videos.show', ['slug' => $video->slug])">
                @if ($embedUrl || $hasUpload)
                    <x-site.video-player :title="$video->title" :poster="$poster" :embed-url="$embedUrl"
                        :stream-url="$hasUpload ? PublicUrl::route('videos.stream', ['slug' => $video->slug]) : null"
                        class="aspect-[1.75]" />
                @else
                    <img src="{{ $poster }}" alt="" class="aspect-[1.75] w-full rounded-2xl object-cover">
                    <p class="mt-3 text-site-muted">{{ __('website.videos.unavailable') }}</p>
                @endif
            </x-site.gallery-description>
        </article>
    </div>
</x-site.layout>
