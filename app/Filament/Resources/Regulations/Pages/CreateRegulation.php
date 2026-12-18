<?php

namespace App\Filament\Resources\Regulations\Pages;

use App\Filament\Resources\Laws\Pages\CreateLaw;
use App\Filament\Resources\Regulations\RegulationResource;

class CreateRegulation extends CreateLaw
{
    protected static string $resource = RegulationResource::class;
}
