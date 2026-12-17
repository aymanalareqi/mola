<?php

namespace App\Filament\Resources\HomeQuickLinks\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\HomeQuickLinks\HomeQuickLinkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHomeQuickLinks extends ListRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = HomeQuickLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
