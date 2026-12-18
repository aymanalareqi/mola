<?php

namespace App\Filament\Resources\Treaties\Pages;

use App\Filament\Resources\Laws\Pages\CreateLaw;
use App\Filament\Resources\Treaties\TreatyResource;

class CreateTreaty extends CreateLaw
{
    protected static string $resource = TreatyResource::class;

    protected ?bool $hasDatabaseTransactions = true;
}
