<?php

namespace App\Filament\Resources\HomeQuickLinks;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\HomeQuickLinks\Pages\CreateHomeQuickLink;
use App\Filament\Resources\HomeQuickLinks\Pages\EditHomeQuickLink;
use App\Filament\Resources\HomeQuickLinks\Pages\ListHomeQuickLinks;
use App\Filament\Resources\HomeQuickLinks\Pages\ViewHomeQuickLink;
use App\Filament\Resources\HomeQuickLinks\Schemas\HomeQuickLinkForm;
use App\Filament\Resources\HomeQuickLinks\Schemas\HomeQuickLinkInfolist;
use App\Filament\Resources\HomeQuickLinks\Tables\HomeQuickLinksTable;
use App\Models\HomeQuickLink;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class HomeQuickLinkResource extends Resource
{
    protected static ?string $model = HomeQuickLink::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Content;

    protected static ?int $navigationSort = 20;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return HomeQuickLinkForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return HomeQuickLinkInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HomeQuickLinksTable::configure($table);
    }

    public static function getModelLabel(): string
    {
        return __('Quick link');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Quick links');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHomeQuickLinks::route('/'),
            'create' => CreateHomeQuickLink::route('/create'),
            'view' => ViewHomeQuickLink::route('/{record}'),
            'edit' => EditHomeQuickLink::route('/{record}/edit'),
        ];
    }
}
