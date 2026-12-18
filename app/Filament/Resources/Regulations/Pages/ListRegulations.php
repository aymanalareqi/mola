<?php

namespace App\Filament\Resources\Regulations\Pages;

use App\Filament\Resources\Laws\Pages\ListLaws;
use App\Filament\Resources\Regulations\RegulationResource;

class ListRegulations extends ListLaws
{
    protected static string $resource = RegulationResource::class;
}
