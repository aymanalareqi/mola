<?php

namespace App\Filament\Resources\GazettePurchases;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\GazettePurchases\Pages\ListGazettePurchases;
use App\Filament\Resources\GazettePurchases\Pages\ViewGazettePurchase;
use App\Filament\Resources\GazettePurchases\Schemas\GazettePurchaseInfolist;
use App\Filament\Resources\GazettePurchases\Tables\GazettePurchasesTable;
use App\Models\GazettePurchase;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class GazettePurchaseResource extends Resource
{
    protected static ?string $model = GazettePurchase::class;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::OfficialGazette;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static ?int $navigationSort = 20;

    protected static ?string $recordTitleAttribute = 'reference';

    public static function getModelLabel(): string
    {
        return __('Gazette purchase');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Gazette purchases');
    }

    public static function infolist(Schema $schema): Schema
    {
        return GazettePurchaseInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GazettePurchasesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGazettePurchases::route('/'),
            'view' => ViewGazettePurchase::route('/{record}'),
        ];
    }
}
