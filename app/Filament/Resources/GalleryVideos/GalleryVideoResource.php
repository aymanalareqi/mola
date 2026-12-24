<?php

namespace App\Filament\Resources\GalleryVideos;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\GalleryVideos\Pages\CreateGalleryVideo;
use App\Filament\Resources\GalleryVideos\Pages\EditGalleryVideo;
use App\Filament\Resources\GalleryVideos\Pages\ListGalleryVideos;
use App\Filament\Resources\GalleryVideos\Pages\ViewGalleryVideo;
use App\Filament\Resources\MediaGallery\Schemas\GalleryForm;
use App\Filament\Resources\MediaGallery\Schemas\GalleryInfolist;
use App\Filament\Resources\MediaGallery\Tables\GalleryTable;
use App\Models\GalleryVideo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class GalleryVideoResource extends Resource
{
    protected static ?string $model = GalleryVideo::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedVideoCamera;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::MediaCenter;

    protected static ?int $navigationSort = 60;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getModelLabel(): string
    {
        return __('Gallery video');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Gallery videos');
    }

    public static function form(Schema $schema): Schema
    {
        return GalleryForm::configure($schema, video: true);
    }

    public static function infolist(Schema $schema): Schema
    {
        return GalleryInfolist::configure($schema, video: true);
    }

    public static function table(Table $table): Table
    {
        return GalleryTable::configure($table, video: true);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGalleryVideos::route('/'),
            'create' => CreateGalleryVideo::route('/create'),
            'view' => ViewGalleryVideo::route('/{record}'),
            'edit' => EditGalleryVideo::route('/{record}/edit'),
        ];
    }
}
