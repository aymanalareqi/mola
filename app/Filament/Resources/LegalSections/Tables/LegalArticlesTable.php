<?php

namespace App\Filament\Resources\LegalSections\Tables;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LegalArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modelLabel(__('Article'))->pluralModelLabel(__('Articles'))
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->reorder())
            ->columns([
                TextColumn::make('number')->label(__('Article number'))->searchable()->sortable(),
                TextColumn::make('title')->label(__('Title'))->searchable()->translatable(),
                TextColumn::make('body')->label(__('Article body'))->limit(80)->searchable()->translatable(),
            ])
            ->defaultSort('number')
            ->headerActions([CreateAction::make()])
            ->recordActions([ViewAction::make(), EditAction::make(), DeleteAction::make()]);
    }
}
