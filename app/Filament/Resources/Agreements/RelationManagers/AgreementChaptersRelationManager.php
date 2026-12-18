<?php

namespace App\Filament\Resources\Agreements\RelationManagers;

use App\Filament\Resources\Agreements\Resources\AgreementChapters\AgreementChapterResource;
use App\Filament\Resources\Laws\RelationManagers\LawChaptersRelationManager;
use Illuminate\Database\Eloquent\Model;

class AgreementChaptersRelationManager extends LawChaptersRelationManager
{
    protected static ?string $relatedResource = AgreementChapterResource::class;

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('Agreement chapters');
    }
}
