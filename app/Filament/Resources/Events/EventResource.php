<?php

namespace App\Filament\Resources\Events;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Resources\Events\Pages\EditEvent;
use App\Filament\Resources\Events\Pages\ListEvents;
use App\Filament\Resources\Events\Pages\ViewEvent;
use App\Filament\Resources\MediaPosts\Schemas\MediaPostForm;
use App\Filament\Resources\MediaPosts\Schemas\MediaPostInfolist;
use App\Filament\Resources\MediaPosts\Tables\MediaPostTable;
use App\Models\Event;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::MediaCenter;

    protected static ?int $navigationSort = 45;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getModelLabel(): string
    {
        return __('Event');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Events');
    }

    public static function form(Schema $schema): Schema
    {
        return MediaPostForm::configure($schema, Event::TYPE_EVENT);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MediaPostInfolist::configure($schema, Event::TYPE_EVENT);
    }

    public static function table(Table $table): Table
    {
        return MediaPostTable::configure($table, event: true)
            ->pushRecordActions([DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEvents::route('/'),
            'create' => CreateEvent::route('/create'),
            'view' => ViewEvent::route('/{record}'),
            'edit' => EditEvent::route('/{record}/edit'),
        ];
    }
}
