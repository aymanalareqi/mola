<?php

namespace App\Filament\Resources\HomeQuickLinks\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HomeQuickLinksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label(__('Title'))->searchable()->translatable(),
                ImageColumn::make('icon_path')->label(__('Icon'))->visibility('public')->imageSize(32),
                TextColumn::make('sort_order')->label(__('Sort order'))->sortable(),
                IconColumn::make('published')->label(__('Published'))->boolean(),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}
