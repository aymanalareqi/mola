<?php

namespace App\Filament\Resources\LegalSections\Resources\LegalArticles\Pages;

use App\Filament\Resources\LegalSections\Resources\LegalArticles\LegalArticleResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewLegalArticle extends ViewRecord
{
    use InteractsWithArticleChapter;

    protected static string $resource = LegalArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->backToChapterAction(), EditAction::make()];
    }
}
