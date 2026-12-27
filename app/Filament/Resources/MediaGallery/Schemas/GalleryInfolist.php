<?php

namespace App\Filament\Resources\MediaGallery\Schemas;

use App\Models\GalleryAlbum;
use App\Models\GalleryVideo;
use App\Support\MediaContent;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryInfolist
{
    public static function configure(Schema $schema, bool $video): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Group::make()->columnSpan(['lg' => 2])->schema([
                Section::make(__($video ? 'Video information' : 'Album information'))->schema([
                    TextEntry::make('title')->label(__('Title'))->translatable(),
                    TextEntry::make('description')->label(__('Description'))->placeholder('—')
                        ->formatStateUsing(fn (string $state) => MediaContent::render($state))->translatable(),
                ]),
                ...($video ? [
                    Section::make(__('Video source'))->schema([
                        IconEntry::make('video_path')->label(__('Video file'))
                            ->visible(fn (GalleryVideo $record): bool => blank($record->youtube_id))
                            ->state(fn (GalleryVideo $record): bool => filled($record->video_path))->boolean(),
                        TextEntry::make('youtube_id')->label('YouTube')
                            ->visible(fn (GalleryVideo $record): bool => filled($record->youtube_id)),
                    ]),
                ] : []),
            ]),
            Section::make(__('Publication'))->compact()->schema([
                TextEntry::make('status')->label(__('Status'))->badge(),
                TextEntry::make('published_at')->label(__('Publication date'))->dateTime('j M Y · H:i')->placeholder('—'),
                TextEntry::make('slug')->label(__('Slug')),
                ImageEntry::make($video ? 'thumbnail_path' : 'cover_path')->label($video ? __('Thumbnail') : __('Cover image'))
                    ->disk('uploads')->visibility('public')->height(160),
            ]),
            ...($video ? [] : [
                Section::make(__('Album photos'))->columnSpanFull()->schema([
                    ImageEntry::make('photos.image_path')->label(__('Album photos'))->hiddenLabel()->disk('uploads')->visibility('public')->height(80),
                    TextEntry::make('photo_count')->label(__('Photos'))->state(fn (GalleryAlbum $record): int => $record->photos()->count()),
                ]),
            ]),
        ]);
    }
}
