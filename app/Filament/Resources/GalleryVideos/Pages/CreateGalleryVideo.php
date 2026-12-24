<?php

namespace App\Filament\Resources\GalleryVideos\Pages;

use App\Filament\Resources\GalleryVideos\GalleryVideoResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGalleryVideo extends CreateRecord
{
    protected static string $resource = GalleryVideoResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return ['video_path' => null, 'youtube_id' => null, ...$data];
    }
}
