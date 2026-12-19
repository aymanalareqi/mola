<?php

namespace App\Http\Controllers;

use App\Models\ElectronicService;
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
                $pattern = '%'.strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
                $grammar = $query->getQuery()->getGrammar();

                $query->where(function (Builder $matches) use ($locale, $grammar, $pattern): void {
                    foreach (['title', 'summary', 'description'] as $field) {
                        $localized = "{$field}->{$locale}";
                        $matches->orWhereRaw($grammar->wrap($localized)." like ? escape '!'", [$pattern]);

                        if ($locale !== 'ar') {
                            $matches->orWhere(fn (Builder $fallback) => $fallback
                                ->where(fn (Builder $missing) => $missing->whereNull($localized)->orWhere($localized, ''))
                                ->whereRaw($grammar->wrap("{$field}->ar")." like ? escape '!'", [$pattern]));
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
