<?php

namespace App\Filament\Resources\LegalSections\Resources\LegalArticles\Pages;

use App\Filament\Resources\LegalSections\Resources\LegalArticles\LegalArticleResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditLegalArticle extends EditRecord
{
    use InteractsWithArticleChapter;

    protected static string $resource = LegalArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->backToChapterAction(),
            ViewAction::make(),
            DeleteAction::make()->successRedirectUrl(fn (): string => $this->getResourceUrl()),
        ];
    }
}
