<?php

namespace App\Http\Controllers;

use App\Models\LegalDocument;
use App\Models\LegislationCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ConstitutionController extends Controller
{
    public function show(Request $request): View
    {
        $document = $this->publishedConstitution();
        $chapters = $document->sections()->with('articles:id,legal_section_id,number,title')->get();

        $term = $request->query('q');
        $search = is_string($term) ? Str::limit(trim($term), 100, '') : '';
        $chapterId = $request->query('chapter');
        $chapter = $chapters->firstWhere('id', is_scalar($chapterId) ? $chapterId : null) ?? $chapters->first();
        $chapterIndex = $chapter ? $chapters->search(fn ($item): bool => $item->is($chapter)) : false;

        if ($search === '') {
            $sections = $chapter ? collect([$chapter->load('articles')]) : collect();
        } else {
            $locale = app()->getLocale();
            $number = strtr($search, [
                '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
                '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            ]);
            $matches = function (Builder $query) use ($locale, $number, $search): void {
                $query->where(function (Builder $fields) use ($locale, $number, $search): void {
                    if (ctype_digit($number) && strlen($number) <= 4) {
                        $fields->orWhere('number', (int) $number);
                    }

                    foreach (['title', 'body_text'] as $field) {
                        $fields->orWhereLike("{$field}->{$locale}", "%{$search}%");

                        if ($locale !== 'ar') {
                            $fields->orWhere(fn (Builder $fallback) => $fallback
                                ->where(fn (Builder $empty) => $empty->whereNull("{$field}->{$locale}")->orWhere("{$field}->{$locale}", ''))
                                ->whereLike("{$field}->ar", "%{$search}%"));
                        }
                    }
                });
            };

            $sections = $document->sections()
                ->whereHas('articles', $matches)
                ->with(['articles' => fn ($relation) => $matches($relation->getQuery())])
                ->get();
        }

        return view('legislation.constitution', [
            'navigationGroups' => LegislationCategory::navigationGroups(),
            'document' => $document,
            'chapters' => $chapters,
            'sections' => $sections,
            'chapter' => $chapter,
            'previous' => $chapterIndex !== false ? $chapters->get($chapterIndex - 1) : null,
            'next' => $chapterIndex !== false ? $chapters->get($chapterIndex + 1) : null,
            'search' => $search,
            'hasPdf' => $document->pdf_path && Storage::disk('local')->exists($document->pdf_path),
        ]);
    }

    public function download(): StreamedResponse
    {
        $document = $this->publishedConstitution();
        $disk = Storage::disk('local');
        $path = $document->pdf_path;
        abort_unless(is_string($path) && str_starts_with($path, 'legal-documents/') && $disk->exists($path), 404);

        return $disk->download($path, 'constitution.pdf');
    }

    private function publishedConstitution(): LegalDocument
    {
        return LegalDocument::query()->where('slug', LegalDocument::CONSTITUTION)->where('published', true)->firstOrFail();
    }
}
