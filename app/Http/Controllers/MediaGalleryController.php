<?php

namespace App\Http\Controllers;

use App\Models\GalleryAlbum;
use App\Models\GalleryVideo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaGalleryController extends Controller
{
    public function albums(): View
    {
        $entries = GalleryAlbum::query()->published()->withCount('photos')->latest('published_at')->latest('id')->paginate(4);

        return view('media.gallery', ['entries' => $entries, 'section' => 'photos']);
    }

    public function album(Request $request): View
    {
        $album = GalleryAlbum::query()->published()->with('photos')->where('slug', $request->route('slug'))->firstOrFail();

        return view('media.album', compact('album'));
    }

    public function videos(): View
    {
        $entries = GalleryVideo::query()->published()->latest('published_at')->latest('id')->paginate(4);

        return view('media.gallery', ['entries' => $entries, 'section' => 'videos']);
    }

    public function video(Request $request): View
    {
        $video = $this->publishedVideo($request);

        return view('media.video', [
            'video' => $video,
            'embedUrl' => $video->youtubeEmbedUrl(),
            'hasUpload' => $video->localVideoPath() !== null,
        ]);
    }

    public function stream(Request $request): BinaryFileResponse
    {
        $video = $this->publishedVideo($request);
        $path = $video->localVideoPath();
        abort_unless($path !== null && $video->youtubeEmbedUrl() === null, 404);

        return response()->file(Storage::disk('local')->path($path), [
            'Content-Type' => str_ends_with($path, '.webm') ? 'video/webm' : 'video/mp4',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function publishedVideo(Request $request): GalleryVideo
    {
        return GalleryVideo::query()->published()->where('slug', $request->route('slug'))->firstOrFail();
    }
}
