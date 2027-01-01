<?php

namespace App\Filament\Resources\PaymentMethods\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PaymentMethodsTable
{
    public static function configure(Table $table): Table
    {
        return $table->modifyQueryUsing(fn (Builder $query): Builder => $query->where('code', '!=', 'money-transfer'))->columns([
            TextColumn::make('name')->label(__('Payment method'))->translatable()->searchable(),
            TextColumn::make('code')->label(__('Code'))->searchable(),
            IconColumn::make('is_bank_deposit')->label(__('Bank deposit'))->boolean(),
            IconColumn::make('published')->label(__('Published'))->boolean(),
            TextColumn::make('sort_order')->label(__('Sort order'))->sortable(),
        ])->defaultSort('sort_order')->filters([
            TernaryFilter::make('published')->label(__('Published')),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
