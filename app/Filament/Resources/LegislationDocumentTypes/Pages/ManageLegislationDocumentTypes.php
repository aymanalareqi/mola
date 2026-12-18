<?php

namespace App\Filament\Resources\LegislationDocumentTypes\Pages;

use App\Filament\Resources\LegislationDocumentTypes\LegislationDocumentTypeResource;
use App\Filament\Resources\LegislationLookups\Pages\ManageLegislationLookups;

class ManageLegislationDocumentTypes extends ManageLegislationLookups
{
    protected static string $resource = LegislationDocumentTypeResource::class;
}
