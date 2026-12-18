<?php

namespace App\Filament\Resources\LegislationCategories;

use App\Filament\Resources\LegislationCategories\Pages\ManageLegislationCategories;
use App\Filament\Resources\LegislationLookups\LegislationLookupResource;
use App\Models\LegislationCategory;
use App\Policies\LegislationCategoryPolicy;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class LegislationCategoryResource extends LegislationLookupResource
{
    protected static ?string $model = LegislationCategory::class;

    protected static string $policy = LegislationCategoryPolicy::class;

    protected static ?string $slug = 'legislation-classifications/categories';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?int $navigationSort = 10;

    public static function getModelLabel(): string
    {
        return __('Category');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Categories');
    }

    public static function getPages(): array
    {
        return ['index' => ManageLegislationCategories::route('/')];
    }
}
