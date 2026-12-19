<?php

namespace App\Filament\Resources\ElectronicServices\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\ElectronicServices\ElectronicServiceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListElectronicServices extends ListRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = ElectronicServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
