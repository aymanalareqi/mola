<?php

namespace App\Filament\Resources\RegulationTypes\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\RegulationTypes\RegulationTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageRegulationTypes extends ManageRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = RegulationTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
