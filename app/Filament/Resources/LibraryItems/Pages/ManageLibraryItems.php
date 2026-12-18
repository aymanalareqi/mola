<?php

namespace App\Filament\Resources\LibraryItems\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\LibraryItems\LibraryItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageLibraryItems extends ManageRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = LibraryItemResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
