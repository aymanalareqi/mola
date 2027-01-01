<?php

namespace App\Filament\Resources\Decisions;

use App\Enums\LegalCatalog;
use App\Filament\Resources\Decisions\Pages\CreateDecision;
use App\Filament\Resources\Decisions\Pages\EditDecision;
use App\Filament\Resources\Decisions\Pages\ListDecisions;
use App\Filament\Resources\Decisions\Pages\ViewDecision;
use App\Filament\Resources\Laws\LawResource;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class DecisionResource extends LawResource
{
    protected static LegalCatalog $catalog = LegalCatalog::Decisions;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFlag;

    protected static ?int $navigationSort = 29;

    public static function getModelLabel(): string
    {
        return __('Decision');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Decisions concerning Yemen');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDecisions::route('/'),
            'create' => CreateDecision::route('/create'),
            'view' => ViewDecision::route('/{record}'),
            'edit' => EditDecision::route('/{record}/edit'),
        ];
    }
}
