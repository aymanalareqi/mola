<?php

namespace App\Http\Controllers;

use App\Enums\MinistryPage;
use App\Models\ContentPage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MinistryOverviewController extends Controller
{
    public function __invoke(Request $request): View
    {
        $kind = MinistryPage::from((string) $request->route('page'));
        $page = ContentPage::query()->where('slug', $kind->value)->where('is_active', true)->firstOrFail();
        $navigation = ContentPage::query()->whereIn('slug', array_column(MinistryPage::cases(), 'value'))
            ->orderBy('sort_order')->orderBy('id')
            ->get(['slug', 'icon_path'])->keyBy('slug');
        $navigationRanks = array_flip($navigation->keys()->all());
        $navigationPages = collect(MinistryPage::cases())
            ->sortBy(fn (MinistryPage $page): int => $navigationRanks[$page->value] ?? PHP_INT_MAX);

        return view('ministry.overview', [
            'page' => $page,
            'kind' => $kind,
            'navigationPages' => $navigationPages,
            'iconPaths' => $navigation->pluck('icon_path', 'slug')->all(),
        ]);
    }
}
