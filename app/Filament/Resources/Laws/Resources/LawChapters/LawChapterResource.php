<?php

namespace App\Filament\Resources\Laws\Resources\LawChapters;

use App\Filament\Resources\Laws\LawResource;
use App\Filament\Resources\Laws\Resources\LawChapters\Pages\CreateLawChapter;
use App\Filament\Resources\Laws\Resources\LawChapters\Pages\EditLawChapter;
use App\Filament\Resources\Laws\Resources\LawChapters\Pages\ViewLawChapter;
use App\Filament\Resources\LegalSections\RelationManagers\ArticlesRelationManager;
use App\Filament\Resources\LegalSections\Schemas\LegalSectionForm;
use App\Filament\Resources\LegalSections\Schemas\LegalSectionInfolist;
use App\Filament\Resources\LegalSections\Tables\LegalSectionsTable;
use App\Models\LegalSection;
use Filament\Resources\ParentResourceRegistration;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class LawChapterResource extends Resource
{
    protected static ?string $model = LegalSection::class;

    protected static ?string $slug = 'chapters';

    protected static ?string $recordTitleAttribute = 'title';

    public static function getModelLabel(): string
    {
        return __('Chapter');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Law chapters');
    }

    public static function getParentResourceRegistration(): ParentResourceRegistration
    {
        return LawResource::asParent(childResource: self::class)
            ->relationship('sections')
            ->inverseRelationship('document');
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
            'create' => CreateLawChapter::route('/create'),
            'view' => ViewLawChapter::route('/{record}'),
            'edit' => EditLawChapter::route('/{record}/edit'),
        ];
    }
}
