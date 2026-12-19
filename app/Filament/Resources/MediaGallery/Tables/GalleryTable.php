<?php

namespace App\Filament\Resources\MediaGallery\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GalleryTable
{
    public static function configure(Table $table, bool $video): Table
    {
        $edit = EditAction::make();
        if ($video) {
            $edit->mutateDataUsing(fn (array $data): array => ['video_path' => null, 'youtube_id' => null, ...$data]);
        } else {
            $edit->databaseTransaction();
        }

        return $table->columns([
            ImageColumn::make($video ? 'thumbnail_path' : 'cover_path')->label($video ? __('Thumbnail') : __('Cover image'))->disk('uploads')->visibility('public'),
            TextColumn::make('title')->label(__('Title'))->translatable()->searchable(),
            ...($video ? [] : [TextColumn::make('photos_count')->label(__('Photos'))->counts('photos')->badge()->sortable()]),
            TextColumn::make('published_at')->label(__('Publication date'))->dateTime()->sortable()->placeholder(__('Draft')),
        ])->defaultSort('created_at', 'desc')->recordActions([ViewAction::make(), $edit, DeleteAction::make()]);
    }
}
