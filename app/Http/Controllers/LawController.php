<?php

namespace App\Http\Controllers;

use App\Models\LawCategory;
use App\Models\LegalDocument;
use App\Models\Organization;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LawController extends Controller
{
    public function index(Request $request): View
    {
        $search = $this->queryString($request, 'q');
        $category = $this->queryInteger($request, 'category');
        $year = $this->queryInteger($request, 'year');
        $authority = $this->queryInteger($request, 'authority');
        $published = $this->publishedLaws();

        $laws = (clone $published)->with(['issuingOrganization', 'lawCategory'])
            ->when($category !== null, fn (Builder $query) => $query->where('law_category_id', $category))
            ->when($year !== null, fn (Builder $query) => $query->where('issued_year', $year))
            ->when($authority !== null, fn (Builder $query) => $query->where('issuing_organization_id', $authority));

        if ($search !== '') {
            $locale = app()->getLocale();
            $pattern = "%{$search}%";

            $laws->where(function (Builder $query) use ($locale, $pattern): void {
                $query->whereLike('document_number', $pattern);

                foreach (['title', 'summary'] as $field) {
                    $query->orWhereLike("{$field}->{$locale}", $pattern);

                    if ($locale !== 'ar') {
                        $query->orWhere(fn (Builder $fallback) => $fallback
                            ->where(fn (Builder $empty) => $empty->whereNull("{$field}->{$locale}")->orWhere("{$field}->{$locale}", ''))
                            ->whereLike("{$field}->ar", $pattern));
                    }
                }
            });
        }

        return view('legislation.laws.index', [
            'laws' => $laws->orderByDesc('issued_year')->orderByDesc('id')->paginate(9)->appends([
                'q' => $search !== '' ? $search : null,
                'category' => $category,
                'year' => $year,
                'authority' => $authority,
            ]),
            'categories' => LawCategory::query()->whereIn('id', (clone $published)->select('law_category_id'))
                ->get()->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE),
            'years' => (clone $published)->whereNotNull('issued_year')->distinct()->orderByDesc('issued_year')->pluck('issued_year'),
            'authorities' => Organization::query()->whereIn('id', $published->select('issuing_organization_id'))
                ->get()->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE),
            'search' => $search,
            'category' => $category,
            'year' => $year,
            'authority' => $authority,
        ]);
    }

    public function show(Request $request): View
    {
        $law = $this->publishedLaws()->with(['issuingOrganization', 'lawCategory', 'sections.articles'])
            ->where('slug', $request->route('slug'))->firstOrFail();

        return view('legislation.laws.show', ['law' => $law, 'hasPdf' => $this->pdfPath($law) !== null]);
    }

    public function download(Request $request): StreamedResponse
    {
        $law = $this->publishedLaws()->where('slug', $request->route('slug'))->firstOrFail();
        $path = $this->pdfPath($law);
        abort_if($path === null, 404);

        return Storage::disk('local')->download($path, $law->slug.'.pdf');
    }

    /** @return Builder<LegalDocument> */
    private function publishedLaws(): Builder
    {
        return LegalDocument::query()->laws()->where('is_active', true);
    }

    private function queryString(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_string($value) ? Str::limit(trim($value), 100, '') : '';
    }

    private function queryInteger(Request $request, string $key): ?int
    {
        $value = $this->queryString($request, $key);

        return ctype_digit($value) && strlen($value) <= 18 ? (int) $value : null;
    }

    private function pdfPath(LegalDocument $law): ?string
    {
        $path = $law->pdf_path;

        return is_string($path) && dirname($path) === LegalDocument::LAW_PDF_DIRECTORY
            && Storage::disk('local')->exists($path) ? $path : null;
    }
}
