<?php

namespace App\Filament\Resources\PressReleases;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\MediaPosts\Schemas\MediaPostForm;
use App\Filament\Resources\MediaPosts\Schemas\MediaPostInfolist;
use App\Filament\Resources\MediaPosts\Tables\MediaPostTable;
use App\Filament\Resources\PressReleases\Pages\CreatePressRelease;
use App\Filament\Resources\PressReleases\Pages\EditPressRelease;
use App\Filament\Resources\PressReleases\Pages\ListPressReleases;
use App\Filament\Resources\PressReleases\Pages\ViewPressRelease;
use App\Models\PressRelease;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PressReleaseResource extends Resource
{
    protected static ?string $model = PressRelease::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::MediaCenter;

    protected static ?int $navigationSort = 50;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getModelLabel(): string
    {
        return __('Press release');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Press releases');
    }

    public static function form(Schema $schema): Schema
    {
        return MediaPostForm::configure($schema, PressRelease::TYPE_PRESS_RELEASE);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MediaPostInfolist::configure($schema, PressRelease::TYPE_PRESS_RELEASE);
    }

    public static function table(Table $table): Table
    {
        return MediaPostTable::configure($table, press: true)
            ->pushRecordActions([DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPressReleases::route('/'),
            'create' => CreatePressRelease::route('/create'),
            'view' => ViewPressRelease::route('/{record}'),
            'edit' => EditPressRelease::route('/{record}/edit'),
        ];
    }
}
