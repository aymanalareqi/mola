<?php

namespace App\Http\Controllers;

use App\Enums\LegalCatalog;
use App\Enums\PublicationType;
use App\Models\GazetteIssue;
use App\Models\LegalDocument;
use App\Models\LibraryItem;
use App\Models\Publication;
use App\Support\PublicUrl;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as Query;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PublicSearchController extends Controller
{
    public const array SCOPES = ['all', 'legislation', 'gazette', 'publications', 'library'];

    public function __invoke(Request $request): View
    {
        $term = $request->query('q');
        $search = is_string($term) ? Str::limit(Str::trim($term), 100, '') : '';
        $scope = $request->query('scope');
        $scope = in_array($scope, self::SCOPES, true) ? $scope : 'all';
        $results = null;

        if ($search !== '') {
            $locale = app()->getLocale();
            $sources = $scope === 'all' ? array_slice(self::SCOPES, 1) : [$scope];
            $queries = array_merge(...array_map(fn (string $source): array => $this->queries($source, $search, $locale), $sources));
            $matches = array_shift($queries);

            foreach ($queries as $query) {
                $matches->unionAll($query);
            }

            $results = DB::query()->fromSub($matches, 'matches')
                ->orderByDesc('updated_at')->orderBy('scope')->orderByDesc('id')
                ->paginate(12)->appends(['q' => $search, 'scope' => $scope])
                ->through(function (object $row) use ($locale): array {
                    $titles = json_decode($row->title, true);
                    $title = filled($titles[$locale] ?? null) ? $titles[$locale] : ($titles['ar'] ?? '');

                    return [
                        'title' => $title,
                        'scope' => $row->scope,
                        'url' => match ($row->scope) {
                            'legislation' => $row->slug === LegalDocument::CONSTITUTION
                                ? PublicUrl::route('legislation.index')
                                : PublicUrl::route('legislation.'.$row->kind.'.show', ['slug' => $row->slug]),
                            'gazette' => PublicUrl::route('gazette.show', ['slug' => $row->slug]),
                            'publications' => PublicUrl::route(PublicationType::from($row->kind)->routeName(), ['item' => $row->slug]),
                            'library' => PublicUrl::route('legal-library.index', ['item' => $row->slug]),
                        },
                    ];
                });
        }

        return view('search.index', compact('search', 'scope', 'results'));
    }

    /** @return list<Query> */
    private function queries(string $scope, string $search, string $locale): array
    {
        $activeDocuments = LegalDocument::query()->where('is_active', true);

        return match ($scope) {
            'legislation' => [
                $this->matching((clone $activeDocuments)->where('slug', LegalDocument::CONSTITUTION), $scope, 'catalog', $search, $locale),
                ...array_map(fn (LegalCatalog $catalog): Query => $this->matching(
                    (clone $activeDocuments)->inCatalog($catalog),
                    $scope,
                    'catalog',
                    $search,
                    $locale,
                    fields: $catalog->isInternationalInstrument() ? ['title', 'summary', 'subject'] : ['title', 'summary'],
                    number: 'document_number',
                    year: $catalog->isInternationalInstrument() ? 'signed_year' : 'issued_year',
                ), LegalCatalog::cases()),
            ],
            'gazette' => [$this->matching(GazetteIssue::query()->published(), $scope, 'null', $search, $locale, ['title', 'description'], 'issue_number', 'published_on')],
            'publications' => [$this->matching(Publication::query()->published(), $scope, 'type', $search, $locale, ['title', 'summary'])],
            'library' => [$this->matching(LibraryItem::query()->published(), $scope, 'null', $search, $locale, ['title', 'author_name', 'subject', 'summary'], year: 'publication_year')],
        };
    }

    /** @param list<string> $fields */
    private function matching(
        Builder $query,
        string $scope,
        string $kind,
        string $search,
        string $locale,
        array $fields = ['title'],
        ?string $number = null,
        ?string $year = null,
    ): Query {
        $digits = strtr($search, array_combine(mb_str_split('٠١٢٣٤٥٦٧٨٩۰۱۲۳۴۵۶۷۸۹'), str_split('01234567890123456789')));
        $query->where(function (Builder $matches) use ($fields, $search, $locale, $number, $year, $digits): void {
            foreach ($fields as $field) {
                $this->contains($matches, "{$field}->{$locale}", $search, 'or');

                if ($locale !== 'ar') {
                    $matches->orWhere(function (Builder $fallback) use ($field, $search, $locale): void {
                        $fallback->where(fn (Builder $empty) => $empty->whereNull("{$field}->{$locale}")->orWhere("{$field}->{$locale}", ''));
                        $this->contains($fallback, "{$field}->ar", $search);
                    });
                }
            }

            if ($number !== null) {
                $this->contains($matches, $number, $search, 'or');

                if ($digits !== $search) {
                    $this->contains($matches, $number, $digits, 'or');
                }
            }

            if ($year !== null && strlen($digits) === 4 && ctype_digit($digits)) {
                $year === 'published_on'
                    ? $matches->orWhereYear($year, (int) $digits)
                    : $matches->orWhere($year, (int) $digits);
            }
        });

        return $query->select('id', 'slug', 'title', 'updated_at')
            ->selectRaw("? as scope, {$kind} as kind", [$scope])->toBase();
    }

    private function contains(Builder $query, string $column, string $value, string $boolean = 'and'): void
    {
        $column = $query->getQuery()->getGrammar()->wrap($column);
        $value = strtr($value, ['!' => '!!', '%' => '!%', '_' => '!_']);

        $query->whereRaw("{$column} like ? escape '!'", ["%{$value}%"], $boolean);
    }
}
