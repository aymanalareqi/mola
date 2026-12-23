<?php

namespace App\Http\Controllers;

use App\Enums\PublicationType;
use App\Models\Publication;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicationController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->route('type');
        $type = is_string($type) ? PublicationType::from($type) : null;
        $currentSection = $type?->routeName() ?? 'publications.archive';
        $term = $request->query('q');
        $search = is_string($term) ? Str::limit(trim($term), 100, '') : '';
        $locale = app()->getLocale();
        $item = $request->query('item');

        $publications = Publication::query()->published()
            ->when($type, fn (Builder $query) => $query->where('type', $type->value))
            ->when(is_string($item) && $item !== '', fn (Builder $query) => $query->where('slug', $item))
            ->when($search !== '', function (Builder $query) use ($locale, $search): void {
                $pattern = "%{$search}%";

                $query->where(function (Builder $matches) use ($locale, $pattern): void {
                    foreach (['title', 'summary'] as $field) {
                        $matches->orWhereLike("{$field}->{$locale}", $pattern);

                        if ($locale !== 'ar') {
                            $matches->orWhere(fn (Builder $fallback) => $fallback
                                ->where(fn (Builder $missing) => $missing->whereNull("{$field}->{$locale}")->orWhere("{$field}->{$locale}", ''))
                                ->whereLike("{$field}->ar", $pattern));
                        }
                    }
                });
            })
            ->latest('published_at')->latest('id')->paginate(6)
            ->appends($search === '' ? [] : ['q' => $search]);

        return view('publications.index', compact('publications', 'currentSection', 'search'));
    }

    public function download(Request $request): StreamedResponse
    {
        $publication = Publication::query()->published()->where('slug', $request->route('slug'))->firstOrFail();
        $path = $publication->downloadablePath();
        abort_if($path === null, 404);

        return Storage::disk('local')->download($path, $publication->slug.'.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
