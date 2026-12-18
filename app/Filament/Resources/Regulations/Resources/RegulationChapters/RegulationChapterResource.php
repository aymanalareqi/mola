<?php

namespace App\Filament\Resources\Regulations\Resources\RegulationChapters;

use App\Filament\Resources\Laws\Resources\LawChapters\LawChapterResource;
use App\Filament\Resources\Regulations\RegulationResource;
use App\Filament\Resources\Regulations\Resources\RegulationChapters\Pages\CreateRegulationChapter;
use App\Filament\Resources\Regulations\Resources\RegulationChapters\Pages\EditRegulationChapter;
use App\Filament\Resources\Regulations\Resources\RegulationChapters\Pages\ViewRegulationChapter;
use Filament\Resources\ParentResourceRegistration;

class RegulationChapterResource extends LawChapterResource
{
    public static function getPluralModelLabel(): string
    {
        return __('Regulation chapters');
    }

    public static function getParentResourceRegistration(): ParentResourceRegistration
    {
        return RegulationResource::asParent(childResource: self::class)
            ->relationship('sections')
            ->inverseRelationship('document');
    }

    public static function getPages(): array
    {
        return [
            'create' => CreateRegulationChapter::route('/create'),
            'view' => ViewRegulationChapter::route('/{record}'),
            'edit' => EditRegulationChapter::route('/{record}/edit'),
        ];
    }
}
