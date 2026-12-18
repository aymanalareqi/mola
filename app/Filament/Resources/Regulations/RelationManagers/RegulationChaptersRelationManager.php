<?php

namespace App\Filament\Resources\Regulations\RelationManagers;

use App\Filament\Resources\Laws\RelationManagers\LawChaptersRelationManager;
use App\Filament\Resources\Regulations\Resources\RegulationChapters\RegulationChapterResource;
use Illuminate\Database\Eloquent\Model;

class RegulationChaptersRelationManager extends LawChaptersRelationManager
{
    protected static ?string $relatedResource = RegulationChapterResource::class;

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('Regulation chapters');
    }
}
