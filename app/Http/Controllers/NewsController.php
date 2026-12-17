<?php

namespace App\Http\Controllers;

use App\Models\MediaPost;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $term = $request->query('q');
        $search = is_string($term) ? Str::limit(trim($term), 100, '') : '';
        $locale = app()->getLocale();

        $articles = MediaPost::query()->news()->published()->latestPublished()
            ->when($search !== '', function (Builder $query) use ($locale, $search): void {
                $query->where(function (Builder $titles) use ($locale, $search): void {
                    $titles->whereLike("title->{$locale}", "%{$search}%");

                    if ($locale !== 'ar') {
                        $titles->orWhere(function (Builder $fallback) use ($locale, $search): void {
                            $fallback->where(fn (Builder $missing) => $missing
                                ->whereNull("title->{$locale}")->orWhere("title->{$locale}", ''))
                                ->whereLike('title->ar', "%{$search}%");
                        });
                    }
                });
            })
            ->paginate(4, ['id', 'slug', 'title', 'cover_path', 'published_at'])
            ->appends(['q' => $search]);

        return view('news.index', ['articles' => $articles, 'search' => $search]);
    }

    public function show(Request $request): View
    {
        $article = MediaPost::query()->news()->published()->where('slug', $request->route('slug'))->firstOrFail();
        $related = MediaPost::query()->news()->published()->latestPublished()
            ->whereKeyNot($article->getKey())->limit(3)->get(['id', 'slug', 'title', 'cover_path', 'published_at']);

        return view('news.show', ['article' => $article, 'related' => $related]);
    }
}
