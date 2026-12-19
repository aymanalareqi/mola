<?php

namespace App\Filament\Resources\GazettePurchases\Tables;

use App\Enums\GazettePurchaseStatus;
use App\Models\GazettePurchase;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GazettePurchasesTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('issue_title')->label(__('Gazette issue'))->searchable(),
            TextColumn::make('buyer_email')->label(__('Email address'))->searchable(),
            TextColumn::make('transfer_reference')->label(__('Transfer reference'))->searchable(),
            TextColumn::make('amount')->label(__('Price'))->state(fn (GazettePurchase $record): string => $record->amountLabel()),
            TextColumn::make('status')->label(__('Status'))->badge(),
            TextColumn::make('created_at')->label(__('Created at'))->dateTime()->sortable(),
        ])->defaultSort('created_at', 'desc')->filters([
            SelectFilter::make('status')->label(__('Status'))->options(GazettePurchaseStatus::class),
        ])->recordActions([ViewAction::make()]);
    }
}
