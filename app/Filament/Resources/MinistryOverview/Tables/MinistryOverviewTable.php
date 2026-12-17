<?php

namespace App\Filament\Resources\MinistryOverview\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MinistryOverviewTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label(__('Title'))->translatable(),
            IconColumn::make('is_active')->label(__('Active'))->boolean(),
        ])->recordActions([ViewAction::make(), EditAction::make()]);
    }
}
