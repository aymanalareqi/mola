<?php

namespace App\Filament\Resources\MediaPosts\Tables;

use App\Enums\MediaPostStatus;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MediaPostTable
{
    public static function configure(Table $table, bool $event = false, bool $press = false): Table
    {
        return $table
            ->columns([
                ...($press ? [] : [ImageColumn::make('cover_path')->label(__('Image'))->visibility('public')]),
                TextColumn::make('title')->label(__('Title'))->translatable()->searchable(),
                ...($event ? [TextColumn::make('event_on')->label(__('Event date'))->date()->sortable()] : []),
                TextColumn::make('status')->label(__('Status'))->badge(),
                TextColumn::make('published_at')->label(__('Publication date'))->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([SelectFilter::make('status')->label(__('Status'))->options(MediaPostStatus::class)])
            ->recordActions([ViewAction::make(), EditAction::make()]);
    }
}
