<?php

namespace App\Filament\Resources\Laws\Pages;

use App\Filament\Resources\Laws\LawResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewLaw extends ViewRecord
{
    protected static string $resource = LawResource::class;

    protected function getHeaderActions(): array
    {
        return [EditAction::make()];
    }
}
