<?php

namespace App\Filament\Resources\AgreementCategories;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\AgreementCategories\Pages\ManageAgreementCategories;
use App\Filament\Resources\AgreementCategories\Schemas\AgreementCategoryForm;
use App\Filament\Resources\AgreementCategories\Schemas\AgreementCategoryInfolist;
use App\Filament\Resources\AgreementCategories\Tables\AgreementCategoriesTable;
use App\Models\AgreementCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AgreementCategoryResource extends Resource
{
    protected static ?string $model = AgreementCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Legislation;

    protected static ?int $navigationSort = 36;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return __('Agreement category');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Agreement categories');
    }

    public static function form(Schema $schema): Schema
    {
        return AgreementCategoryForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AgreementCategoryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AgreementCategoriesTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ManageAgreementCategories::route('/')];
    }
}
