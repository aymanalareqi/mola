<?php

namespace App\Filament\Resources\Publications\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PublicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover_path')->label(__('Cover image'))->disk('uploads')->visibility('public'),
                TextColumn::make('title')->label(__('Title'))->translatable()->searchable(),
                TextColumn::make('published_at')->label(__('Publication date'))->dateTime()->sortable()->placeholder(__('Draft')),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([ViewAction::make(), EditAction::make(), DeleteAction::make()]);
    }
}
