<?php

namespace App\Filament\Resources\GazetteIssues\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class GazetteIssuesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('issue_number')->label(__('Issue number'))->badge()->searchable(),
                TextColumn::make('title')->label(__('Title'))->translatable()->searchable(),
                TextColumn::make('published_on')->label(__('Publication date'))->date()->sortable(),
                IconColumn::make('published')->label(__('Published'))->boolean(),
            ])
            ->defaultSort('published_on', 'desc')
            ->filters([TernaryFilter::make('published')->label(__('Published'))])
            ->recordActions([ViewAction::make(), EditAction::make()]);
    }
}
