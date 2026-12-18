<?php

namespace App\Filament\Resources\LegalSections\Pages;

use App\Filament\Resources\LegalSections\LegalSectionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewLegalSection extends ViewRecord
{
    protected static string $resource = LegalSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
