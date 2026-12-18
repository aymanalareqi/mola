<?php

namespace App\Filament\Resources\HomeSlides;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\HomeSlides\Pages\CreateHomeSlide;
use App\Filament\Resources\HomeSlides\Pages\EditHomeSlide;
use App\Filament\Resources\HomeSlides\Pages\ListHomeSlides;
use App\Filament\Resources\HomeSlides\Pages\ViewHomeSlide;
use App\Filament\Resources\HomeSlides\Schemas\HomeSlideForm;
use App\Filament\Resources\HomeSlides\Schemas\HomeSlideInfolist;
use App\Filament\Resources\HomeSlides\Tables\HomeSlidesTable;
use App\Models\HomeSlide;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class HomeSlideResource extends Resource
{
    protected static ?string $model = HomeSlide::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Content;

    protected static ?int $navigationSort = 10;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return HomeSlideForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return HomeSlideInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HomeSlidesTable::configure($table);
    }

    public static function getModelLabel(): string
    {
        return __('Home slide');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Home slides');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHomeSlides::route('/'),
            'create' => CreateHomeSlide::route('/create'),
            'view' => ViewHomeSlide::route('/{record}'),
            'edit' => EditHomeSlide::route('/{record}/edit'),
        ];
    }
}
