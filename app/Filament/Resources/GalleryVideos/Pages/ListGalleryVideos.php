<?php

namespace App\Filament\Resources\GalleryVideos\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\GalleryVideos\GalleryVideoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGalleryVideos extends ListRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = GalleryVideoResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
