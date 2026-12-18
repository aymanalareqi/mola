<?php

namespace App\Filament\Resources\Laws;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\Laws\Pages\CreateLaw;
use App\Filament\Resources\Laws\Pages\EditLaw;
use App\Filament\Resources\Laws\Pages\ListLaws;
use App\Filament\Resources\Laws\Pages\ViewLaw;
use App\Filament\Resources\Laws\RelationManagers\LawChaptersRelationManager;
use App\Filament\Resources\Laws\Schemas\LawForm;
use App\Filament\Resources\Laws\Schemas\LawInfolist;
use App\Filament\Resources\Laws\Tables\LawsTable;
use App\Models\LegalDocument;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

/** @extends resource<LegalDocument> */
class LawResource extends Resource
{
    protected static ?string $model = LegalDocument::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Legislation;

    protected static ?int $navigationSort = 20;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getModelLabel(): string
    {
        return __('Law');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Laws in force');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->laws();
    }

    public static function form(Schema $schema): Schema
    {
        return LawForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LawInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LawsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return ['chapters' => LawChaptersRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLaws::route('/'),
            'create' => CreateLaw::route('/create'),
            'view' => ViewLaw::route('/{record}'),
            'edit' => EditLaw::route('/{record}/edit'),
        ];
    }
}
