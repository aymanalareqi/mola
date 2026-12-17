<?php

namespace App\Filament\Resources\HomeSlides\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\HomeSlides\HomeSlideResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHomeSlides extends ListRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = HomeSlideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
