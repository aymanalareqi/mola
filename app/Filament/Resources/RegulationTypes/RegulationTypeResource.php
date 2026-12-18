<?php

namespace App\Filament\Resources\RegulationTypes;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\RegulationTypes\Pages\ManageRegulationTypes;
use App\Filament\Resources\RegulationTypes\Schemas\RegulationTypeForm;
use App\Filament\Resources\RegulationTypes\Schemas\RegulationTypeInfolist;
use App\Filament\Resources\RegulationTypes\Tables\RegulationTypesTable;
use App\Models\RegulationType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RegulationTypeResource extends Resource
{
    protected static ?string $model = RegulationType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Legislation;

    protected static ?int $navigationSort = 35;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return __('Regulation type');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Regulation types');
    }

    public static function form(Schema $schema): Schema
    {
        return RegulationTypeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RegulationTypeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RegulationTypesTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ManageRegulationTypes::route('/')];
    }
}
