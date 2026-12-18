<?php

namespace App\Filament\Resources\AgreementTypes\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\AgreementTypes\AgreementTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAgreementTypes extends ManageRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = AgreementTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
