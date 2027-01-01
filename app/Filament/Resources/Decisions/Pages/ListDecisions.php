<?php

namespace App\Filament\Resources\Decisions\Pages;

use App\Filament\Resources\Decisions\DecisionResource;
use App\Filament\Resources\Laws\Pages\ListLaws;

class ListDecisions extends ListLaws
{
    protected static string $resource = DecisionResource::class;
}
