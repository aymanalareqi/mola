<?php

namespace App\Filament\Resources\MinistryOverview\Pages;

use App\Filament\Resources\MinistryOverview\MinistryOverviewResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMinistryOverview extends ViewRecord
{
    protected static string $resource = MinistryOverviewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
