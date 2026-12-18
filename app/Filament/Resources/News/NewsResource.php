<?php

namespace App\Filament\Resources\News;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\MediaPosts\Schemas\MediaPostForm;
use App\Filament\Resources\MediaPosts\Schemas\MediaPostInfolist;
use App\Filament\Resources\MediaPosts\Tables\MediaPostTable;
use App\Filament\Resources\News\Pages\CreateNews;
use App\Filament\Resources\News\Pages\EditNews;
use App\Filament\Resources\News\Pages\ListNews;
use App\Filament\Resources\News\Pages\ViewNews;
use App\Models\MediaPost;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class NewsResource extends Resource
{
    protected static ?string $model = MediaPost::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::MediaCenter;

    protected static ?int $navigationSort = 40;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return MediaPostForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MediaPostInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MediaPostTable::configure($table);
    }

    public static function getModelLabel(): string
    {
        return __('News article');
    }

    public static function getPluralModelLabel(): string
    {
        return __('News');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('type', MediaPost::TYPE_NEWS);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNews::route('/'),
            'create' => CreateNews::route('/create'),
            'view' => ViewNews::route('/{record}'),
            'edit' => EditNews::route('/{record}/edit'),
        ];
    }
}
