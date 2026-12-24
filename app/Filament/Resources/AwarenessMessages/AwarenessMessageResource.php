<?php

namespace App\Filament\Resources\AwarenessMessages;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\AwarenessMessages\Pages\CreateAwarenessMessage;
use App\Filament\Resources\AwarenessMessages\Pages\EditAwarenessMessage;
use App\Filament\Resources\AwarenessMessages\Pages\ListAwarenessMessages;
use App\Filament\Resources\AwarenessMessages\Pages\ViewAwarenessMessage;
use App\Filament\Resources\MediaPosts\Schemas\MediaPostForm;
use App\Filament\Resources\MediaPosts\Schemas\MediaPostInfolist;
use App\Filament\Resources\MediaPosts\Tables\MediaPostTable;
use App\Models\AwarenessMessage;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AwarenessMessageResource extends Resource
{
    protected static ?string $model = AwarenessMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLightBulb;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::MediaCenter;

    protected static ?int $navigationSort = 55;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getModelLabel(): string
    {
        return __('Awareness message');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Awareness messages');
    }

    public static function form(Schema $schema): Schema
    {
        return MediaPostForm::configure($schema, AwarenessMessage::TYPE_AWARENESS);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MediaPostInfolist::configure($schema, AwarenessMessage::TYPE_AWARENESS);
    }

    public static function table(Table $table): Table
    {
        return MediaPostTable::configure($table)->pushRecordActions([DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAwarenessMessages::route('/'),
            'create' => CreateAwarenessMessage::route('/create'),
            'view' => ViewAwarenessMessage::route('/{record}'),
            'edit' => EditAwarenessMessage::route('/{record}/edit'),
        ];
    }
}
