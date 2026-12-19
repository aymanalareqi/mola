<?php

namespace App\Http\Controllers;

use App\Models\AwarenessMessage;
use App\Models\Event;
use App\Models\MediaPost;
use App\Models\PressRelease;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $section = $request->route('media');
        $term = $request->query('q');
        $search = is_string($term) ? Str::limit(trim($term), 100, '') : '';

        $articles = $this->publishedPosts($section)
            ->matchingTitle($search, app()->getLocale())
            ->paginate(4, ['id', 'slug', 'title', 'cover_path', 'published_at', 'event_on', 'summary', 'body'])
            ->appends($search !== '' ? ['q' => $search] : []);

        return view('media.index', compact('articles', 'search', 'section'));
    }

    public function show(Request $request): View
    {
        $section = $request->route('media');
        $query = $this->publishedPosts($section);
        $article = (clone $query)->where('slug', $request->route('slug'))->firstOrFail();
        $related = $query->whereKeyNot($article->getKey())->limit(3)
            ->get(['id', 'slug', 'title', 'cover_path', 'published_at', 'event_on']);

        return view('media.show', compact('article', 'related', 'section'));
    }

    public function streamNewsVideo(Request $request): BinaryFileResponse
    {
        $article = MediaPost::query()->news()->published()->where('slug', $request->route('slug'))->firstOrFail();
        $path = $article->newsVideoPath((int) $request->route('clip'));
        abort_if($path === null, 404);

        return response()->file(Storage::disk('local')->path($path), [
            'Content-Type' => str_ends_with($path, '.webm') ? 'video/webm' : 'video/mp4',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** @return Builder<AwarenessMessage>|Builder<Event>|Builder<MediaPost>|Builder<PressRelease> */
    private function publishedPosts(string $section): Builder
    {
        $query = match ($section) {
            'awareness' => AwarenessMessage::query(),
            'events' => Event::query(),
            'press-releases' => PressRelease::query(),
            default => MediaPost::query()->news(),
        };

        return $query->published()->latestPublished();
    }
}
