<?php

namespace App\Filament\Resources\Decisions\Pages;

use App\Filament\Resources\Decisions\DecisionResource;
use App\Filament\Resources\Laws\Pages\EditLaw;

class EditDecision extends EditLaw
{
    protected static string $resource = DecisionResource::class;

    protected ?bool $hasDatabaseTransactions = true;
}
