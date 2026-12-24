<?php

namespace App\Filament\Resources\AwarenessMessages\Pages;

use App\Filament\Resources\AwarenessMessages\AwarenessMessageResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAwarenessMessage extends ViewRecord
{
    protected static string $resource = AwarenessMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [EditAction::make()];
    }
}
