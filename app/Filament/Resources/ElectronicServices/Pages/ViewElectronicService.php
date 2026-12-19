<?php

namespace App\Filament\Resources\ElectronicServices\Pages;

use App\Filament\Resources\ElectronicServices\ElectronicServiceResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewElectronicService extends ViewRecord
{
    protected static string $resource = ElectronicServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
