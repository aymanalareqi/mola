<?php

namespace App\Filament\Resources\AgreementTypes;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\AgreementTypes\Pages\ManageAgreementTypes;
use App\Filament\Resources\AgreementTypes\Schemas\AgreementTypeForm;
use App\Filament\Resources\AgreementTypes\Schemas\AgreementTypeInfolist;
use App\Filament\Resources\AgreementTypes\Tables\AgreementTypesTable;
use App\Models\AgreementType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AgreementTypeResource extends Resource
{
    protected static ?string $model = AgreementType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Legislation;

    protected static ?int $navigationSort = 37;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return __('Agreement type');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Agreement types');
    }

    public static function form(Schema $schema): Schema
    {
        return AgreementTypeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AgreementTypeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AgreementTypesTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ManageAgreementTypes::route('/')];
    }
}
