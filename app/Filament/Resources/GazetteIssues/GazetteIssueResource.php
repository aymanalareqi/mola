<?php

namespace App\Filament\Resources\GazetteIssues;

use App\Enums\AdminNavigationGroup;
use App\Filament\Resources\GazetteIssues\Pages\CreateGazetteIssue;
use App\Filament\Resources\GazetteIssues\Pages\EditGazetteIssue;
use App\Filament\Resources\GazetteIssues\Pages\ListGazetteIssues;
use App\Filament\Resources\GazetteIssues\Pages\ViewGazetteIssue;
use App\Filament\Resources\GazetteIssues\Schemas\GazetteIssueForm;
use App\Filament\Resources\GazetteIssues\Schemas\GazetteIssueInfolist;
use App\Filament\Resources\GazetteIssues\Tables\GazetteIssuesTable;
use App\Models\GazetteIssue;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class GazetteIssueResource extends Resource
{
    protected static ?string $model = GazetteIssue::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::OfficialGazette;

    protected static ?int $navigationSort = 10;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return GazetteIssueForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return GazetteIssueInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GazetteIssuesTable::configure($table);
    }

    public static function getModelLabel(): string
    {
        return __('Gazette issue');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Gazette issues');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGazetteIssues::route('/'),
            'create' => CreateGazetteIssue::route('/create'),
            'view' => ViewGazetteIssue::route('/{record}'),
            'edit' => EditGazetteIssue::route('/{record}/edit'),
        ];
    }
}
