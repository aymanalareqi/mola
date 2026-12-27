<?php

namespace App\Http\Controllers;

use App\Models\ContentPage;
use App\Support\SiteNavigation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MinistryOverviewController extends Controller
{
    public function __invoke(Request $request): View
    {
        $slug = $request->route('page') ?? $request->route('slug');
        $page = ContentPage::query()->where('slug', $slug)->where('published', true)->firstOrFail();
        abort_unless($page->slug === $slug && ($request->route('page') !== null || ! $page->ministryPage()), 404);

        return view('ministry.overview', [
            'page' => $page,
            'kind' => $page->ministryPage(),
            'navigation' => new SiteNavigation,
        ]);
    }
}
