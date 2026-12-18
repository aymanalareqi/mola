<?php

namespace App\Filament\Resources\LibraryCategories\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\LibraryCategories\LibraryCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageLibraryCategories extends ManageRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = LibraryCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
