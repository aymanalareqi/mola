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

        return view('ministry.overview', ['page' => $page, 'kind' => $kind]);
    }
}
