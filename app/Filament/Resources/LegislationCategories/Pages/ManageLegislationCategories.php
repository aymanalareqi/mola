<?php

namespace App\Filament\Resources\LegislationCategories\Pages;

use App\Filament\Resources\LegislationCategories\LegislationCategoryResource;
use App\Filament\Resources\LegislationLookups\Pages\ManageLegislationLookups;

class ManageLegislationCategories extends ManageLegislationLookups
{
    protected static string $resource = LegislationCategoryResource::class;
}
