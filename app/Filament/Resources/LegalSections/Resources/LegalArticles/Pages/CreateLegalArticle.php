<?php

namespace App\Filament\Resources\LegalSections\Resources\LegalArticles\Pages;

use App\Filament\Resources\LegalSections\Resources\LegalArticles\LegalArticleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLegalArticle extends CreateRecord
{
    use InteractsWithArticleChapter;

    protected static string $resource = LegalArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->backToChapterAction()];
    }
}
