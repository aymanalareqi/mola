<?php

namespace App\Filament\Resources\PaymentMethods\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class PaymentMethodsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label(__('Name'))->translatable()->searchable(),
            TextColumn::make('code')->label(__('Code'))->searchable(),
            IconColumn::make('published')->label(__('Published'))->boolean(),
            TextColumn::make('sort_order')->label(__('Sort order'))->sortable(),
        ])->defaultSort('sort_order')->filters([
            TernaryFilter::make('published')->label(__('Published')),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
