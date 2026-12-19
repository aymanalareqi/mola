<?php

namespace App\Filament\Resources\GalleryVideos\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\GalleryVideos\GalleryVideoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageGalleryVideos extends ManageRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = GalleryVideoResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->mutateDataUsing(fn (array $data): array => ['video_path' => null, 'youtube_id' => null, ...$data])];
    }
}
