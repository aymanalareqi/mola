<?php

namespace App\Filament\Resources\GalleryAlbums;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\GalleryAlbums\Pages\CreateGalleryAlbum;
use App\Filament\Resources\GalleryAlbums\Pages\EditGalleryAlbum;
use App\Filament\Resources\GalleryAlbums\Pages\ListGalleryAlbums;
use App\Filament\Resources\GalleryAlbums\Pages\ViewGalleryAlbum;
use App\Filament\Resources\MediaGallery\Schemas\GalleryForm;
use App\Filament\Resources\MediaGallery\Schemas\GalleryInfolist;
use App\Filament\Resources\MediaGallery\Tables\GalleryTable;
use App\Models\GalleryAlbum;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class GalleryAlbumResource extends Resource
{
    protected static ?string $model = GalleryAlbum::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::MediaCenter;

    protected static ?int $navigationSort = 55;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getModelLabel(): string
    {
        return __('Photo album');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Photo albums');
    }

    public static function form(Schema $schema): Schema
    {
        return GalleryForm::configure($schema, video: false);
    }

    public static function infolist(Schema $schema): Schema
    {
        return GalleryInfolist::configure($schema, video: false);
    }

    public static function table(Table $table): Table
    {
        return GalleryTable::configure($table, video: false);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGalleryAlbums::route('/'),
            'create' => CreateGalleryAlbum::route('/create'),
            'view' => ViewGalleryAlbum::route('/{record}'),
            'edit' => EditGalleryAlbum::route('/{record}/edit'),
        ];
    }
}
