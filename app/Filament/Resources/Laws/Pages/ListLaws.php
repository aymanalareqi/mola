<?php

namespace App\Filament\Resources\Laws\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\Laws\LawResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLaws extends ListRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = LawResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
