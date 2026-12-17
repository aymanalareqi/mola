<?php

namespace App\Filament\Resources\GazetteIssues\Pages;

use App\Filament\Resources\GazetteIssues\GazetteIssueResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditGazetteIssue extends EditRecord
{
    protected static string $resource = GazetteIssueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
