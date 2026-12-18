<?php

namespace App\Filament\Resources\Agreements;

use App\Enums\LegalCatalog;
use App\Filament\Resources\Agreements\Pages\CreateAgreement;
use App\Filament\Resources\Agreements\Pages\EditAgreement;
use App\Filament\Resources\Agreements\Pages\ListAgreements;
use App\Filament\Resources\Agreements\Pages\ViewAgreement;
use App\Filament\Resources\Agreements\RelationManagers\AgreementChaptersRelationManager;
use App\Filament\Resources\Laws\LawResource;
use App\Filament\Resources\LegalDocuments\Schemas\InternationalInstrumentForm;
use App\Filament\Resources\LegalDocuments\Schemas\InternationalInstrumentInfolist;
use App\Filament\Resources\LegalDocuments\Tables\InternationalInstrumentsTable;
use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AgreementResource extends LawResource
{
    protected static LegalCatalog $catalog = LegalCatalog::Agreements;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentDuplicate;

    protected static ?int $navigationSort = 27;

    public static function getModelLabel(): string
    {
        return __('Agreement');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Agreements');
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
        return ['chapters' => AgreementChaptersRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAgreements::route('/'),
            'create' => CreateAgreement::route('/create'),
            'view' => ViewAgreement::route('/{record}'),
            'edit' => EditAgreement::route('/{record}/edit'),
        ];
    }
}
