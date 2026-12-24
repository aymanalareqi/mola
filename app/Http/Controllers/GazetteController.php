<?php

namespace App\Http\Controllers;

use App\Models\GazetteIssue;
use App\Models\PaymentMethod;
use App\Support\PublicUrl;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class GazetteController extends Controller
{
    public function index(Request $request): View
    {
        $term = $request->query('q');
        $search = is_string($term) ? Str::limit(trim($term), 100, '') : '';
        $selectedIssue = $request->query('issue');
        $locale = app()->getLocale();
        $year = $request->integer('year');
        $month = $request->integer('month');

        $published = GazetteIssue::query()->published();
        $years = (clone $published)->distinct()->pluck('published_on')
            ->map(fn ($date): int => $date->year)->unique()->sortDesc()->values();

        $year = $years->containsStrict($year) ? $year : null;
        $month = $month >= 1 && $month <= 12 ? $month : null;

        $issues = $published->latestPublished()
            ->when(is_string($selectedIssue), fn (Builder $query) => $query->where('slug', $selectedIssue))
            ->when($year, fn (Builder $query) => $query->whereYear('published_on', $year))
            ->when($month, fn (Builder $query) => $query->whereMonth('published_on', $month))
            ->when($search !== '', function (Builder $query) use ($locale, $search): void {
                $query->where(function (Builder $matches) use ($locale, $search): void {
                    $matches->whereLike('issue_number', "%{$search}%")->orWhereLike("title->{$locale}", "%{$search}%");

                    if ($locale !== 'ar') {
                        $matches->orWhere(fn (Builder $fallback) => $fallback
                            ->where(fn (Builder $missing) => $missing->whereNull("title->{$locale}")->orWhere("title->{$locale}", ''))
                            ->whereLike('title->ar', "%{$search}%"));
                    }
                });
            })
            ->paginate(6, ['id', 'issue_number', 'slug', 'title', 'published_on', 'price', 'currency_code', 'pdf_path'])
            ->appends(['q' => $search, 'year' => $year, 'month' => $month]);

        $methods = PaymentMethod::query()->available()->orderBy('sort_order')->orderBy('id')->get();
        $openPurchase = $request->boolean('purchase') && is_string($selectedIssue) ? $selectedIssue : null;

        return view('gazette.index', compact('issues', 'years', 'year', 'month', 'search', 'methods', 'openPurchase'));
    }

    public function show(Request $request): RedirectResponse
    {
        $issue = GazetteIssue::query()->published()->where('slug', $request->route('slug'))->firstOrFail();

        return redirect(PublicUrl::route('gazette.index', array_filter([
            'issue' => $issue->slug,
            'purchase' => $request->boolean('purchase') ? 1 : null,
        ])));
    }
}
