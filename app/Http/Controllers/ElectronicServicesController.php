<?php

namespace App\Http\Controllers;

use App\Models\ElectronicService;
use App\Support\SearchText;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ElectronicServicesController extends Controller
{
    public function __invoke(Request $request): View
    {
        $term = $request->query('q');
        $search = is_string($term) ? Str::limit(Str::trim($term), 100, '') : '';
        $locale = app()->getLocale();
        $services = ElectronicService::query()->published()
            ->when($search !== '', function (Builder $query) use ($search, $locale): void {
                $query->where(function (Builder $matches) use ($locale, $search): void {
                    foreach (['title', 'summary', 'description'] as $field) {
                        $localized = "{$field}->{$locale}";
                        SearchText::whereContains($matches, $localized, $search, 'or');

                        if ($locale !== 'ar') {
                            $matches->orWhere(function (Builder $fallback) use ($localized, $field, $search): void {
                                $fallback->where(fn (Builder $missing) => $missing->whereNull($localized)->orWhere($localized, ''));
                                SearchText::whereContains($fallback, "{$field}->ar", $search);
                            });
                        }
                    }
                });
            })
            ->orderBy('sort_order')->orderBy('id')->paginate(12)
            ->appends($search === '' ? [] : ['q' => $search]);

        return view('services.index', compact('search', 'services'));
    }

    public function show(Request $request): View
    {
        $service = ElectronicService::query()->published()->where('slug', $request->route('service'))->firstOrFail();

        return view('services.show', ['service' => $service]);
    }
}
