<?php

namespace App\Filament\Resources\LegalSections\RelationManagers;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\LegalSections\Resources\LegalArticles\LegalArticleResource;
use App\Filament\Resources\LegalSections\Tables\LegalArticlesTable;
use App\Models\LegalSection;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ArticlesRelationManager extends RelationManager
{
    use InteractsWithTranslatableColumns;

    protected static string $relationship = 'articles';

    protected static ?string $relatedResource = LegalArticleResource::class;

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('Articles');
    }

    public function table(Table $table): Table
    {
        $chapter = $this->getOwnerRecord();
        abort_unless($chapter instanceof LegalSection, 404);

        return LegalArticlesTable::configure($table, $chapter);
    }
}
