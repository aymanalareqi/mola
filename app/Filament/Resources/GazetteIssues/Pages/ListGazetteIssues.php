<?php

namespace App\Filament\Resources\GazetteIssues\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\GazetteIssues\GazetteIssueResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGazetteIssues extends ListRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = GazetteIssueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
