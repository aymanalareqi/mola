<?php

namespace App\Filament\Resources\ElectronicServices\Tables;

use App\Models\ElectronicService;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Gate;

class ElectronicServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label(__('Title'))->searchable()->translatable(),
                ImageColumn::make('icon_path')->label(__('Icon'))->disk('uploads')->visibility('public')->imageSize(32),
                TextColumn::make('sort_order')->label(__('Sort order'))->sortable(),
                IconColumn::make('published')->label(__('Published'))->boolean(),
                TextColumn::make('updated_at')->label(__('Last updated'))->dateTime()->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order', fn (): bool => Gate::forUser(Filament::auth()->user())->allows('reorder', ElectronicService::class))
            ->filters([TernaryFilter::make('published')->label(__('Published'))])
            ->recordActions([ViewAction::make(), EditAction::make()]);
    }
}
