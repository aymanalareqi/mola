<?php

namespace App\Filament\Resources\Treaties\RelationManagers;

use App\Filament\Resources\Laws\RelationManagers\LawChaptersRelationManager;
use App\Filament\Resources\Treaties\Resources\TreatyChapters\TreatyChapterResource;
use Illuminate\Database\Eloquent\Model;

class TreatyChaptersRelationManager extends LawChaptersRelationManager
{
    protected static ?string $relatedResource = TreatyChapterResource::class;

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('Treaty chapters');
    }
}
