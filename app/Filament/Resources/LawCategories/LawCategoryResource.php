<?php

namespace App\Filament\Resources\LawCategories;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\LawCategories\Pages\ManageLawCategories;
use App\Filament\Resources\LawCategories\Schemas\LawCategoryForm;
use App\Filament\Resources\LawCategories\Schemas\LawCategoryInfolist;
use App\Filament\Resources\LawCategories\Tables\LawCategoriesTable;
use App\Models\LawCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class LawCategoryResource extends Resource
{
    protected static ?string $model = LawCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Legislation;

    protected static ?int $navigationSort = 30;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return __('Law category');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Law categories');
    }

    public static function form(Schema $schema): Schema
    {
        return LawCategoryForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LawCategoryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LawCategoriesTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ManageLawCategories::route('/')];
    }
}
