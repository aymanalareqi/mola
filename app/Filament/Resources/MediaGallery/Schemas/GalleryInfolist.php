<?php

namespace App\Filament\Resources\MediaGallery\Schemas;

use App\Models\GalleryAlbum;
use App\Models\GalleryVideo;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryInfolist
{
    public static function configure(Schema $schema, bool $video): Schema
    {
        return $schema->components([
            Section::make(__($video ? 'Video information' : 'Album information'))->columnSpanFull()->columns(2)->schema([
                TextEntry::make('title')->label(__('Title'))->translatable(),
                TextEntry::make('slug')->label(__('Slug')),
                TextEntry::make('description')->label(__('Description'))->placeholder('—')->translatable(),
                ImageEntry::make($video ? 'thumbnail_path' : 'cover_path')->label($video ? __('Thumbnail') : __('Cover image'))->disk('uploads')->visibility('public'),
            ]),
            $video
                ? Section::make(__('Video source'))->columnSpanFull()->columns(2)->schema([
                    IconEntry::make('video_path')->label(__('Video file'))->state(fn (GalleryVideo $record): bool => filled($record->video_path))->boolean(),
                    TextEntry::make('youtube_id')->label('YouTube')->placeholder('—'),
                ])
                : Section::make(__('Album photos'))->columnSpanFull()->schema([
                    ImageEntry::make('photos.image_path')->label(__('Album photos'))->disk('uploads')->visibility('public')->height(80),
                    TextEntry::make('photo_count')->label(__('Photos'))->state(fn (GalleryAlbum $record): int => $record->photos()->count()),
                ]),
            Section::make(__('Publication'))->columnSpanFull()->schema([
                TextEntry::make('published_at')->label(__('Publication date'))->dateTime()->placeholder(__('Draft')),
            ]),
        ]);
    }
}
