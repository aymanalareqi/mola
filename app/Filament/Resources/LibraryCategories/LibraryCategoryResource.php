<?php

namespace App\Filament\Resources\LibraryCategories;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\LibraryCategories\Pages\ManageLibraryCategories;
use App\Filament\Resources\LibraryCategories\Schemas\LibraryCategoryForm;
use App\Filament\Resources\LibraryCategories\Schemas\LibraryCategoryInfolist;
use App\Filament\Resources\LibraryCategories\Tables\LibraryCategoriesTable;
use App\Models\LibraryCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class LibraryCategoryResource extends Resource
{
    protected static ?string $model = LibraryCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::LegalLibrary;

    protected static ?int $navigationSort = 20;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return __('Library category');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Library categories');
    }

    public static function form(Schema $schema): Schema
    {
        return LibraryCategoryForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LibraryCategoryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LibraryCategoriesTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ManageLibraryCategories::route('/')];
    }
}
