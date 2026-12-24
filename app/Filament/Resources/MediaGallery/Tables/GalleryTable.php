<?php

namespace App\Filament\Resources\MediaGallery\Tables;

use App\Enums\MediaPostStatus;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GalleryTable
{
    public static function configure(Table $table, bool $video): Table
    {
        return $table->columns([
            ImageColumn::make($video ? 'thumbnail_path' : 'cover_path')->label($video ? __('Thumbnail') : __('Cover image'))->disk('uploads')->visibility('public'),
            TextColumn::make('title')->label(__('Title'))->translatable()->searchable(),
            ...($video ? [] : [TextColumn::make('photos_count')->label(__('Photos'))->counts('photos')->badge()->sortable()]),
            TextColumn::make('status')->label(__('Status'))->badge(),
            TextColumn::make('published_at')->label(__('Publication date'))->dateTime()->sortable(),
        ])->defaultSort('created_at', 'desc')
            ->filters([SelectFilter::make('status')->label(__('Status'))->options(MediaPostStatus::class)])
            ->recordActions([ViewAction::make(), EditAction::make(), DeleteAction::make()]);
    }
}
