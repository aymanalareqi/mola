<?php

namespace App\Filament\Resources\Treaties;

use App\Enums\LegalCatalog;
use App\Filament\Resources\Laws\LawResource;
use App\Filament\Resources\LegalDocuments\Schemas\InternationalInstrumentForm;
use App\Filament\Resources\LegalDocuments\Schemas\InternationalInstrumentInfolist;
use App\Filament\Resources\LegalDocuments\Tables\InternationalInstrumentsTable;
use App\Filament\Resources\Treaties\Pages\CreateTreaty;
use App\Filament\Resources\Treaties\Pages\EditTreaty;
use App\Filament\Resources\Treaties\Pages\ListTreaties;
use App\Filament\Resources\Treaties\Pages\ViewTreaty;
use App\Filament\Resources\Treaties\RelationManagers\TreatyChaptersRelationManager;
use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TreatyResource extends LawResource
{
    protected static LegalCatalog $catalog = LegalCatalog::Treaties;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentDuplicate;

    protected static ?int $navigationSort = 28;

    public static function getModelLabel(): string
    {
        return __('Treaty');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Treaties');
    }

    public static function form(Schema $schema): Schema
    {
        return InternationalInstrumentForm::configure($schema, static::$catalog);
    }

    public static function infolist(Schema $schema): Schema
    {
        return InternationalInstrumentInfolist::configure($schema, static::$catalog);
    }

    public static function table(Table $table): Table
    {
        return InternationalInstrumentsTable::configure($table, static::$catalog);
    }

    public static function getRelations(): array
    {
        return ['chapters' => TreatyChaptersRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTreaties::route('/'),
            'create' => CreateTreaty::route('/create'),
            'view' => ViewTreaty::route('/{record}'),
            'edit' => EditTreaty::route('/{record}/edit'),
        ];
    }
}
