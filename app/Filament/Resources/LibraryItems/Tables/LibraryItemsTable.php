<?php

namespace App\Filament\Resources\LibraryItems\Tables;

use App\Models\LibraryCategory;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LibraryItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover_path')->label(__('Cover image'))->disk('uploads')->visibility('public'),
                TextColumn::make('title')->label(__('Title'))->translatable()->searchable(),
                TextColumn::make('author_name')->label(__('Author'))->translatable()->searchable()->toggleable(),
                TextColumn::make('category.name')->label(__('Library category'))->badge(),
                TextColumn::make('publication_year')->label(__('Publication year'))->sortable(),
                TextColumn::make('published_at')->label(__('Publication date'))->dateTime()->sortable()->placeholder(__('Draft')),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('library_category_id')->label(__('Library category'))->relationship('category', 'name')
                    ->getOptionLabelFromRecordUsing(fn (LibraryCategory $record): string => $record->name),
            ])
            ->recordActions([ViewAction::make(), EditAction::make(), DeleteAction::make()]);
    }
}
