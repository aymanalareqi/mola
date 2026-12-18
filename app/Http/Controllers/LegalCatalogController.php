<?php

namespace App\Http\Controllers;

use App\Enums\LegalCatalog;
use App\Models\AgreementCategory;
use App\Models\AgreementType;
use App\Models\LegalDocument;
use App\Models\Organization;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LegalCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $catalog = LegalCatalog::from($request->route('catalog'));
        $isAgreement = $catalog === LegalCatalog::Agreements;
        $categoryColumn = $catalog->categoryColumn();
        $typeColumn = $isAgreement ? 'agreement_type_id' : $categoryColumn;
        $typeRelationship = $isAgreement ? 'agreementType' : $catalog->categoryRelationship();
        $typeModel = $isAgreement ? AgreementType::class : $catalog->categoryModel();
        $yearColumn = $isAgreement ? 'signed_year' : 'issued_year';
        $search = $this->queryString($request, 'q');
        $category = $this->queryInteger($request, 'category');
        $type = $isAgreement ? $this->queryInteger($request, 'type') : $category;
        $year = $this->queryInteger($request, 'year');
        $authority = $this->queryInteger($request, 'authority');
        $published = $this->publishedDocuments($catalog);

        $documents = (clone $published)->with(['issuingOrganization', $typeRelationship])
            ->when($isAgreement && $category !== null, fn (Builder $query) => $query->where($categoryColumn, $category))
            ->when($type !== null, fn (Builder $query) => $query->where($typeColumn, $type))
            ->when($year !== null, fn (Builder $query) => $query->where($yearColumn, $year))
            ->when($authority !== null, fn (Builder $query) => $query->where('issuing_organization_id', $authority));

        if ($search !== '') {
            $locale = app()->getLocale();
            $pattern = "%{$search}%";
            $fields = $isAgreement ? ['title', 'summary', 'subject'] : ['title', 'summary'];

            $documents->where(function (Builder $query) use ($locale, $pattern, $fields): void {
                $query->whereLike('document_number', $pattern);

                foreach ($fields as $field) {
                    $query->orWhereLike("{$field}->{$locale}", $pattern);

                    if ($locale !== 'ar') {
                        $query->orWhere(fn (Builder $fallback) => $fallback
                            ->where(fn (Builder $empty) => $empty->whereNull("{$field}->{$locale}")->orWhere("{$field}->{$locale}", ''))
                            ->whereLike("{$field}->ar", $pattern));
                    }
                }
            });
        }

        return view('legislation.catalog', [
            'catalog' => $catalog,
            'documents' => $documents->orderByDesc($yearColumn)->orderByDesc('id')->paginate(9)->appends([
                'q' => $search !== '' ? $search : null,
                'category' => $category,
                'type' => $isAgreement ? $type : null,
                'year' => $year,
                'authority' => $authority,
            ]),
            'types' => $typeModel::query()->whereIn('id', (clone $published)->select($typeColumn))
                ->get()->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE),
            'agreementCategories' => $isAgreement ? AgreementCategory::query()->orderBy('id')->get() : collect(),
            'years' => (clone $published)->whereNotNull($yearColumn)->distinct()->orderByDesc($yearColumn)->pluck($yearColumn),
            'authorities' => Organization::query()->whereIn('id', $published->select('issuing_organization_id'))
                ->get()->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE),
            'search' => $search,
            'category' => $category,
            'type' => $type,
            'typeRelationship' => $typeRelationship,
            'yearColumn' => $yearColumn,
            'year' => $year,
            'authority' => $authority,
        ]);
    }

    public function show(Request $request): View
    {
        $catalog = LegalCatalog::from($request->route('catalog'));
        $relations = ['issuingOrganization', $catalog->categoryRelationship(), 'sections.articles'];

        if ($catalog === LegalCatalog::Agreements) {
            $relations = [...$relations, 'agreementType', 'agreementParties'];
        }

        $document = $this->publishedDocuments($catalog)->with($relations)
            ->where('slug', $request->route('slug'))->firstOrFail();

        return view('legislation.document', [
            'catalog' => $catalog,
            'document' => $document,
            'hasPdf' => $this->pdfPath($document, $catalog) !== null,
            'implementedLaw' => $catalog === LegalCatalog::Regulations
                ? $document->implementedLaw()->laws()->where('is_active', true)->first()
                : null,
        ]);
    }

    public function download(Request $request): StreamedResponse
    {
        $catalog = LegalCatalog::from($request->route('catalog'));
        $document = $this->publishedDocuments($catalog)->where('slug', $request->route('slug'))->firstOrFail();
        $path = $this->pdfPath($document, $catalog);
        abort_if($path === null, 404);

        return Storage::disk('local')->download($path, $document->slug.'.pdf');
    }

    /** @return Builder<LegalDocument> */
    private function publishedDocuments(LegalCatalog $catalog): Builder
    {
        return LegalDocument::query()->inCatalog($catalog)->where('is_active', true);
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

    private function pdfPath(LegalDocument $document, LegalCatalog $catalog): ?string
    {
        $path = $document->pdf_path;

        return is_string($path) && dirname($path) === $catalog->value
            && Storage::disk('local')->exists($path) ? $path : null;
    }
}
