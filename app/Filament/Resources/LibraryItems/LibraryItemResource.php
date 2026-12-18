<?php

namespace App\Filament\Resources\LibraryItems;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\LibraryItems\Pages\ManageLibraryItems;
use App\Filament\Resources\LibraryItems\Schemas\LibraryItemForm;
use App\Filament\Resources\LibraryItems\Schemas\LibraryItemInfolist;
use App\Filament\Resources\LibraryItems\Tables\LibraryItemsTable;
use App\Models\LibraryItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class LibraryItemResource extends Resource
{
    protected static ?string $model = LibraryItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::LegalLibrary;

    protected static ?int $navigationSort = 10;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getModelLabel(): string
    {
        return __('Library reference');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Library references');
    }

    public static function form(Schema $schema): Schema
    {
        return LibraryItemForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LibraryItemInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LibraryItemsTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ManageLibraryItems::route('/')];
    }
}
