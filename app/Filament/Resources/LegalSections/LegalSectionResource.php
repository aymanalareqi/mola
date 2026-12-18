<?php

namespace App\Filament\Resources\LegalSections;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\LegalSections\Pages\CreateLegalSection;
use App\Filament\Resources\LegalSections\Pages\EditLegalSection;
use App\Filament\Resources\LegalSections\Pages\ListLegalSections;
use App\Filament\Resources\LegalSections\Pages\ViewLegalSection;
use App\Filament\Resources\LegalSections\RelationManagers\ArticlesRelationManager;
use App\Filament\Resources\LegalSections\Schemas\LegalSectionForm;
use App\Filament\Resources\LegalSections\Schemas\LegalSectionInfolist;
use App\Filament\Resources\LegalSections\Tables\LegalSectionsTable;
use App\Models\LegalDocument;
use App\Models\LegalSection;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class LegalSectionResource extends Resource
{
    protected static ?string $model = LegalSection::class;

    protected static ?string $slug = 'legal-documents';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Legislation;

    protected static ?int $navigationSort = 10;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getModelLabel(): string
    {
        return __('Constitution chapter');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Constitution chapters');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereHas('document', fn (Builder $query): Builder => $query->where('slug', LegalDocument::CONSTITUTION));
    }

    public static function canCreate(): bool
    {
        return parent::canCreate() && LegalDocument::query()->where('slug', LegalDocument::CONSTITUTION)->exists();
    }

    public static function form(Schema $schema): Schema
    {
        return LegalSectionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LegalSectionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LegalSectionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return ['articles' => ArticlesRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLegalSections::route('/'),
            'create' => CreateLegalSection::route('/create'),
            'view' => ViewLegalSection::route('/{record}'),
            'edit' => EditLegalSection::route('/{record}/edit'),
        ];
    }
}
