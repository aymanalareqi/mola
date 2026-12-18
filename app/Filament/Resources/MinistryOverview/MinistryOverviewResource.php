<?php

namespace App\Filament\Resources\MinistryOverview;

use App\Enums\AdminNavigationGroup;
use App\Enums\MinistryPage;
use App\Filament\Resources\MinistryOverview\Pages\CreateMinistryOverview;
use App\Filament\Resources\MinistryOverview\Pages\EditMinistryOverview;
use App\Filament\Resources\MinistryOverview\Pages\ListMinistryOverview;
use App\Filament\Resources\MinistryOverview\Pages\ViewMinistryOverview;
use App\Filament\Resources\MinistryOverview\Schemas\MinistryOverviewForm;
use App\Filament\Resources\MinistryOverview\Schemas\MinistryOverviewInfolist;
use App\Filament\Resources\MinistryOverview\Tables\MinistryOverviewTable;
use App\Models\ContentPage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class MinistryOverviewResource extends Resource
{
    protected static ?string $model = ContentPage::class;

    protected static ?string $slug = 'ministry-overview';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Content;

    protected static ?int $navigationSort = 30;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return MinistryOverviewForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MinistryOverviewInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MinistryOverviewTable::configure($table);
    }

    public static function getModelLabel(): string
    {
        return __('Ministry page');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Ministry pages');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereIn('slug', array_column(MinistryPage::cases(), 'value'));
    }

    public static function canCreate(): bool
    {
        return parent::canCreate() && static::getEloquentQuery()->count() < count(MinistryPage::cases());
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMinistryOverview::route('/'),
            'create' => CreateMinistryOverview::route('/create'),
            'view' => ViewMinistryOverview::route('/{record}'),
            'edit' => EditMinistryOverview::route('/{record}/edit'),
        ];
    }
}
