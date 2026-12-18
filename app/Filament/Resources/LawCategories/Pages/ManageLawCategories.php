<?php

namespace App\Filament\Resources\LawCategories\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\LawCategories\LawCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageLawCategories extends ManageRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = LawCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
