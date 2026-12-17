<?php

namespace App\Filament\Resources\HomeQuickLinks\Pages;

use App\Filament\Resources\HomeQuickLinks\HomeQuickLinkResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewHomeQuickLink extends ViewRecord
{
    protected static string $resource = HomeQuickLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
