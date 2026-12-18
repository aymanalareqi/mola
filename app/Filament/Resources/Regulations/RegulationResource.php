<?php

namespace App\Filament\Resources\Regulations;

use App\Enums\LegalCatalog;
use App\Filament\Resources\Laws\LawResource;
use App\Filament\Resources\Regulations\Pages\CreateRegulation;
use App\Filament\Resources\Regulations\Pages\EditRegulation;
use App\Filament\Resources\Regulations\Pages\ListRegulations;
use App\Filament\Resources\Regulations\Pages\ViewRegulation;
use App\Filament\Resources\Regulations\RelationManagers\RegulationChaptersRelationManager;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class RegulationResource extends LawResource
{
    protected static LegalCatalog $catalog = LegalCatalog::Regulations;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?int $navigationSort = 25;

    public static function getModelLabel(): string
    {
        return __('Regulation');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Regulations');
    }

    public static function getRelations(): array
    {
        return ['chapters' => RegulationChaptersRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRegulations::route('/'),
            'create' => CreateRegulation::route('/create'),
            'view' => ViewRegulation::route('/{record}'),
            'edit' => EditRegulation::route('/{record}/edit'),
        ];
    }
}
