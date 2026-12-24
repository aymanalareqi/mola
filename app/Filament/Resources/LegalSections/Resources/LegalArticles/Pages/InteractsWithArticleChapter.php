<?php

namespace App\Filament\Resources\LegalSections\Resources\LegalArticles\Pages;

use App\Enums\LegalCatalog;
use App\Filament\Resources\Agreements\AgreementResource;
use App\Filament\Resources\Agreements\Resources\AgreementChapters\AgreementChapterResource;
use App\Filament\Resources\Laws\LawResource;
use App\Filament\Resources\Laws\Resources\LawChapters\LawChapterResource;
use App\Filament\Resources\LegalDocuments\LegalDocumentResource;
use App\Filament\Resources\LegalSections\LegalSectionResource;
use App\Filament\Resources\Regulations\RegulationResource;
use App\Filament\Resources\Regulations\Resources\RegulationChapters\RegulationChapterResource;
use App\Filament\Resources\Treaties\Resources\TreatyChapters\TreatyChapterResource;
use App\Filament\Resources\Treaties\TreatyResource;
use App\Models\LegalDocument;
use App\Models\LegalSection;
use Filament\Actions\Action;
use Filament\Support\Components\Attributes\Unexposed;
use Illuminate\Database\Eloquent\Model;

trait InteractsWithArticleChapter
{
    #[Unexposed]
    public function getArticleChapter(): LegalSection
    {
        $section = $this->getParentRecord();
        abort_unless($section instanceof LegalSection, 404);

        return $section;
    }

    protected function authorizeParentRecordAccess(): void
    {
        parent::authorizeParentRecordAccess();

        $document = $this->getArticleChapter()->document;
        [$documentResource, $chapterResource] = $this->getLegislationResources($document);
        abort_unless($chapterResource::canAccess(), 403);

        if ($documentResource !== LegalDocumentResource::class) {
            abort_unless($documentResource::canAccess(), 403);
            abort_unless($documentResource::getEloquentQuery()->whereKey($document->getKey())->exists(), 404);
        }
    }

    #[Unexposed]
    public function getResourceBreadcrumbs(): array
    {
        $chapter = $this->getArticleChapter();
        $document = $chapter->document;
        [$documentResource] = $this->getLegislationResources($document);
        $breadcrumbs = $documentResource::canView($document)
            ? [$documentResource::getUrl('view', ['record' => $document]) => $document->title]
            : [$document->title];

        return [...$breadcrumbs, $this->getChapterUrl() => $chapter->title];
    }

    #[Unexposed]
    public function getResourceUrl(?string $name = null, array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?Model $tenant = null, bool $shouldGuessMissingParameters = true): string
    {
        if ($name === null || $name === 'index') {
            return $this->getChapterUrl($isAbsolute);
        }

        $parameters['section'] = $this->getArticleChapter();

        return parent::getResourceUrl($name, $parameters, $isAbsolute, $panel, $tenant, $shouldGuessMissingParameters);
    }

    protected function backToChapterAction(): Action
    {
        return Action::make('backToChapter')->label(__('Back to chapter'))->color('gray')->url($this->getChapterUrl());
    }

    private function getChapterUrl(bool $isAbsolute = true): string
    {
        $chapter = $this->getArticleChapter();
        $document = $chapter->document;
        [, $chapterResource] = $this->getLegislationResources($document);
        $parameters = ['record' => $chapter, 'relation' => 'articles'];
        if ($chapterResource !== LegalSectionResource::class) {
            $parameters['document'] = $document;
        }

        return $chapterResource::getUrl('view', $parameters, isAbsolute: $isAbsolute);
    }

    /** @return array{class-string, class-string} */
    private function getLegislationResources(LegalDocument $document): array
    {
        return match ($document->catalog) {
            LegalCatalog::Laws => [LawResource::class, LawChapterResource::class],
            LegalCatalog::Regulations => [RegulationResource::class, RegulationChapterResource::class],
            LegalCatalog::Agreements => [AgreementResource::class, AgreementChapterResource::class],
            LegalCatalog::Treaties => [TreatyResource::class, TreatyChapterResource::class],
            default => $document->slug === LegalDocument::CONSTITUTION
                ? [LegalDocumentResource::class, LegalSectionResource::class]
                : abort(404),
        };
    }
}
