<?php

namespace App\Filament\Resources\Agreements\Pages;

use App\Filament\Resources\Agreements\AgreementResource;
use App\Filament\Resources\Laws\Pages\ListLaws;

class ListAgreements extends ListLaws
{
    protected static string $resource = AgreementResource::class;
}
