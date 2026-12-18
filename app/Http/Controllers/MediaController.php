<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\MediaPost;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $section = $request->route('media') === 'events' ? 'events' : 'news';
        $term = $request->query('q');
        $search = is_string($term) ? Str::limit(trim($term), 100, '') : '';

        $articles = $this->publishedPosts($section)
            ->matchingTitle($search, app()->getLocale())
            ->paginate(4, ['id', 'slug', 'title', 'cover_path', 'published_at', 'event_on'])
            ->appends($search !== '' ? ['q' => $search] : []);

        return view('media.index', compact('articles', 'search', 'section'));
    }

    public function show(Request $request): View
    {
        $section = $request->route('media') === 'events' ? 'events' : 'news';
        $query = $this->publishedPosts($section);
        $article = (clone $query)->where('slug', $request->route('slug'))->firstOrFail();
        $related = $query->whereKeyNot($article->getKey())->limit(3)
            ->get(['id', 'slug', 'title', 'cover_path', 'published_at', 'event_on']);

        return view('media.show', compact('article', 'related', 'section'));
    }

    /** @return Builder<Event>|Builder<MediaPost> */
    private function publishedPosts(string $section): Builder
    {
        $query = $section === 'events' ? Event::query() : MediaPost::query()->news();

        return $query->published()->latestPublished();
    }
}
