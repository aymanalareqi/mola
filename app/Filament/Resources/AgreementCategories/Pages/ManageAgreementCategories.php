<?php

namespace App\Filament\Resources\AgreementCategories\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\AgreementCategories\AgreementCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAgreementCategories extends ManageRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = AgreementCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
