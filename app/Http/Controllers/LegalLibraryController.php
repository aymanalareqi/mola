<?php

namespace App\Http\Controllers;

use App\Models\LibraryCategory;
use App\Models\LibraryItem;
use App\Models\Organization;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LegalLibraryController extends Controller
{
    public function index(Request $request): View
    {
        $term = $request->query('q');
        $search = is_string($term) ? Str::limit(trim($term), 100, '') : '';
        $categories = LibraryCategory::query()->orderBy('sort_order')->orderBy('id')->get();
        $published = LibraryItem::query()->published();
        $organizations = Organization::query()->whereIn('id', (clone $published)->select('organization_id'))
            ->get()->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE);
        $years = (clone $published)->whereNotNull('publication_year')
            ->distinct()->orderByDesc('publication_year')->pluck('publication_year');

        $key = $request->query('category');
        $category = is_string($key) && $key !== '' ? $categories->firstWhere('key', $key) : null;
        $organization = $this->positiveInteger($request->query('organization'));
        $organization = $organizations->contains('id', $organization) ? $organization : null;
        $year = $this->positiveInteger($request->query('year'));
        $year = $years->containsStrict($year) ? $year : null;
        $locale = app()->getLocale();
        $item = $request->query('item');

        $items = $published->with('category')
            ->when(is_string($item) && $item !== '', fn (Builder $query) => $query->where('slug', $item))
            ->when($category, fn (Builder $query, LibraryCategory $category) => $query->whereBelongsTo($category, 'category'))
            ->when($organization, fn (Builder $query) => $query->where('organization_id', $organization))
            ->when($year, fn (Builder $query) => $query->where('publication_year', $year))
            ->when($search !== '', function (Builder $query) use ($locale, $search): void {
                $pattern = "%{$search}%";

                $query->where(function (Builder $matches) use ($locale, $pattern): void {
                    foreach (['title', 'author_name', 'subject'] as $field) {
                        $matches->orWhereLike("{$field}->{$locale}", $pattern);

                        if ($locale !== 'ar') {
                            $matches->orWhere(fn (Builder $fallback) => $fallback
                                ->where(fn (Builder $missing) => $missing->whereNull("{$field}->{$locale}")->orWhere("{$field}->{$locale}", ''))
                                ->whereLike("{$field}->ar", $pattern));
                        }
                    }
                });
            })
            ->latest('published_at')->latest('id')->paginate(8)
            ->appends(array_filter([
                'q' => $search !== '' ? $search : null,
                'category' => $category?->key,
                'organization' => $organization,
                'year' => $year,
            ], fn ($value): bool => $value !== null));

        return view('legal-library.index', [
            'items' => $items,
            'categoryOptions' => $categories->pluck('name', 'key')->all(),
            'organizationOptions' => $organizations->pluck('name', 'id')->all(),
            'yearOptions' => $years->mapWithKeys(fn ($year): array => [$year => (string) $year])->all(),
            'categoryKey' => $category?->key,
            'organization' => $organization,
            'year' => $year,
            'search' => $search,
        ]);
    }

    public function download(Request $request): StreamedResponse
    {
        $reference = LibraryItem::query()->published()->where('slug', $request->route('slug'))->firstOrFail();
        $path = $reference->downloadablePath();
        abort_if($path === null, 404);

        return Storage::disk('local')->download($path, $reference->slug.'.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }

    private function positiveInteger(mixed $input): ?int
    {
        return is_string($input) && ctype_digit($input) && strlen($input) <= 18 && (int) $input > 0
            ? (int) $input
            : null;
    }
}
