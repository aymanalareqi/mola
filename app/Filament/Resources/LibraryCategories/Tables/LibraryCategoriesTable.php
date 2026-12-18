<?php

namespace App\Filament\Resources\LibraryCategories\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LibraryCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label(__('Name'))->translatable()->searchable(),
                TextColumn::make('items_count')->label(__('Linked references'))->counts('items')->badge()->sortable(),
                TextColumn::make('sort_order')->label(__('Sort order'))->sortable(),
            ])
            ->defaultSort('sort_order')
            ->recordActions([ViewAction::make(), EditAction::make(), DeleteAction::make()]);
    }
}
