<?php

namespace App\Filament\Resources\LegislationLookups;

use App\Enums\AdminNavigationGroup;
use App\Enums\LegalCatalog;
use App\Filament\Resources\LegislationLookups\Schemas\LegislationLookupForm;
use App\Filament\Resources\LegislationLookups\Schemas\LegislationLookupInfolist;
use App\Filament\Resources\LegislationLookups\Tables\LegislationLookupsTable;
use App\Policies\LegislationLookupPolicy;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use UnitEnum;

abstract class LegislationLookupResource extends Resource
{
    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::LegislationLookups;

    protected static ?string $recordTitleAttribute = 'name';

    /** @var class-string<LegislationLookupPolicy> */
    protected static string $policy;

    /** @return list<LegalCatalog> */
    public static function visibleCatalogs(): array
    {
        return array_values(array_filter(static::$policy::catalogs(), fn (LegalCatalog $catalog): bool => Gate::allows('viewCatalog', [static::getModel(), $catalog])
        ));
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereIn('catalog', static::visibleCatalogs());
    }

    public static function form(Schema $schema): Schema
    {
        return LegislationLookupForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LegislationLookupInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LegislationLookupsTable::configure($table);
    }
}
