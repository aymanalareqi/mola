<?php

namespace App\Filament\Resources\Regulations\Pages;

use App\Filament\Resources\Laws\Pages\EditLaw;
use App\Filament\Resources\Regulations\RegulationResource;

class EditRegulation extends EditLaw
{
    protected static string $resource = RegulationResource::class;
}
