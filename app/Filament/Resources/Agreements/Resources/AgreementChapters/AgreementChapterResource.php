<?php

namespace App\Filament\Resources\Agreements\Resources\AgreementChapters;

use App\Filament\Resources\Agreements\AgreementResource;
use App\Filament\Resources\Agreements\Resources\AgreementChapters\Pages\CreateAgreementChapter;
use App\Filament\Resources\Agreements\Resources\AgreementChapters\Pages\EditAgreementChapter;
use App\Filament\Resources\Agreements\Resources\AgreementChapters\Pages\ViewAgreementChapter;
use App\Filament\Resources\Laws\Resources\LawChapters\LawChapterResource;
use Filament\Resources\ParentResourceRegistration;

class AgreementChapterResource extends LawChapterResource
{
    public static function getPluralModelLabel(): string
    {
        return __('Agreement chapters');
    }

    public static function getParentResourceRegistration(): ParentResourceRegistration
    {
        return AgreementResource::asParent(childResource: self::class)
            ->relationship('sections')
            ->inverseRelationship('document');
    }

    public static function getPages(): array
    {
        return [
            'create' => CreateAgreementChapter::route('/create'),
            'view' => ViewAgreementChapter::route('/{record}'),
            'edit' => EditAgreementChapter::route('/{record}/edit'),
        ];
    }
}
