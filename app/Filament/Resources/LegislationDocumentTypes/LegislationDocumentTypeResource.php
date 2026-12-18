<?php

namespace App\Filament\Resources\LegislationDocumentTypes;

use App\Filament\Resources\LegislationDocumentTypes\Pages\ManageLegislationDocumentTypes;
use App\Filament\Resources\LegislationLookups\LegislationLookupResource;
use App\Models\LegislationDocumentType;
use App\Policies\LegislationDocumentTypePolicy;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class LegislationDocumentTypeResource extends LegislationLookupResource
{
    protected static ?string $model = LegislationDocumentType::class;

    protected static string $policy = LegislationDocumentTypePolicy::class;

    protected static ?string $slug = 'legislation-classifications/document-types';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?int $navigationSort = 20;

    public static function getModelLabel(): string
    {
        return __('Type');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Types');
    }

    public static function getPages(): array
    {
        return ['index' => ManageLegislationDocumentTypes::route('/')];
    }
}
