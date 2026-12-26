<?php

namespace App\Filament\Resources\ElectronicServices;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\ElectronicServices\Pages\CreateElectronicService;
use App\Filament\Resources\ElectronicServices\Pages\EditElectronicService;
use App\Filament\Resources\ElectronicServices\Pages\ListElectronicServices;
use App\Filament\Resources\ElectronicServices\Pages\ViewElectronicService;
use App\Filament\Resources\ElectronicServices\Schemas\ElectronicServiceForm;
use App\Filament\Resources\ElectronicServices\Schemas\ElectronicServiceInfolist;
use App\Filament\Resources\ElectronicServices\Tables\ElectronicServicesTable;
use App\Models\ElectronicService;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ElectronicServiceResource extends Resource
{
    protected static bool $isDiscovered = false;

    protected static ?string $model = ElectronicService::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::ElectronicServices;

    protected static ?int $navigationSort = 10;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return ElectronicServiceForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ElectronicServiceInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ElectronicServicesTable::configure($table);
    }

    public static function getNavigationLabel(): string
    {
        return __('Services directory');
    }

    public static function getModelLabel(): string
    {
        return __('Electronic service');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Electronic Services');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListElectronicServices::route('/'),
            'create' => CreateElectronicService::route('/create'),
            'view' => ViewElectronicService::route('/{record}'),
            'edit' => EditElectronicService::route('/{record}/edit'),
        ];
    }
}
