<?php

namespace App\Filament\Resources\GazetteIssues\Pages;

use App\Filament\Resources\GazetteIssues\GazetteIssueResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewGazetteIssue extends ViewRecord
{
    protected static string $resource = GazetteIssueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
