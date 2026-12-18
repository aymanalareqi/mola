<?php

namespace App\Filament\Resources\Treaties\Resources\TreatyChapters;

use App\Filament\Resources\Laws\Resources\LawChapters\LawChapterResource;
use App\Filament\Resources\Treaties\Resources\TreatyChapters\Pages\CreateTreatyChapter;
use App\Filament\Resources\Treaties\Resources\TreatyChapters\Pages\EditTreatyChapter;
use App\Filament\Resources\Treaties\Resources\TreatyChapters\Pages\ViewTreatyChapter;
use App\Filament\Resources\Treaties\TreatyResource;
use Filament\Resources\ParentResourceRegistration;

class TreatyChapterResource extends LawChapterResource
{
    public static function getPluralModelLabel(): string
    {
        return __('Treaty chapters');
    }

    public static function getParentResourceRegistration(): ParentResourceRegistration
    {
        return TreatyResource::asParent(childResource: self::class)
            ->relationship('sections')
            ->inverseRelationship('document');
    }

    public static function getPages(): array
    {
        return [
            'create' => CreateTreatyChapter::route('/create'),
            'view' => ViewTreatyChapter::route('/{record}'),
            'edit' => EditTreatyChapter::route('/{record}/edit'),
        ];
    }
}
