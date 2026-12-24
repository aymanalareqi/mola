<?php

namespace App\Filament\Resources\LegalDocuments\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class LegalDocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label(__('Title'))->searchable()->translatable(),
            TextColumn::make('sections_count')->label(__('Chapters'))->counts('sections'),
            IconColumn::make('published')->label(__('Published'))->boolean(),
            TextColumn::make('updated_at')->label(__('Last updated'))->dateTime()->sortable(),
        ])->filters([
            TernaryFilter::make('published')->label(__('Published')),
        ])->recordActions([ViewAction::make(), EditAction::make()]);
    }
}
