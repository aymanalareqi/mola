<?php

namespace App\Filament\Resources\Laws\RelationManagers;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\Laws\Resources\LawChapters\LawChapterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class LawChaptersRelationManager extends RelationManager
{
    use InteractsWithTranslatableColumns;

    protected static ?string $relatedResource = LawChapterResource::class;

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('Law chapters');
    }

    public function table(Table $table): Table
    {
        return $table->headerActions([CreateAction::make()]);
    }
}
