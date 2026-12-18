<?php

namespace App\Filament\Resources\Treaties\Pages;

use App\Filament\Resources\Laws\Pages\EditLaw;
use App\Filament\Resources\Treaties\TreatyResource;

class EditTreaty extends EditLaw
{
    protected static string $resource = TreatyResource::class;

    protected ?bool $hasDatabaseTransactions = true;
}
