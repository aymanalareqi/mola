<?php

namespace App\Filament\Resources\Agreements\Pages;

use App\Filament\Resources\Agreements\AgreementResource;
use App\Filament\Resources\Laws\Pages\EditLaw;

class EditAgreement extends EditLaw
{
    protected static string $resource = AgreementResource::class;

    protected ?bool $hasDatabaseTransactions = true;
}
