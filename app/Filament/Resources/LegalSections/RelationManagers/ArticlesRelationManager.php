<?php

namespace App\Filament\Resources\LegalSections\RelationManagers;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\LegalSections\Schemas\LegalArticleForm;
use App\Filament\Resources\LegalSections\Schemas\LegalArticleInfolist;
use App\Filament\Resources\LegalSections\Tables\LegalArticlesTable;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ArticlesRelationManager extends RelationManager
{
    use InteractsWithTranslatableColumns;

    protected static string $relationship = 'articles';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('Articles');
    }

    public function form(Schema $schema): Schema
    {
        return LegalArticleForm::configure($schema);
    }

    public function infolist(Schema $schema): Schema
    {
        return LegalArticleInfolist::configure($schema);
    }

    public function table(Table $table): Table
    {
        return LegalArticlesTable::configure($table);
    }
}
