<?php

namespace App\Filament\Resources\MinistryOverview\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\MinistryOverview\MinistryOverviewResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMinistryOverview extends ListRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = MinistryOverviewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
