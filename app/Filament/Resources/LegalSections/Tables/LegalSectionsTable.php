<?php

namespace App\Filament\Resources\LegalSections\Tables;

use App\Filament\Resources\LegalSections\LegalSectionResource;
use App\Filament\Resources\LegalSections\Pages\ListLegalSections;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class LegalSectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number')->label(__('Chapter number'))->searchable()->sortable(),
                TextColumn::make('title')->label(__('Title'))->searchable()->translatable(),
                TextColumn::make('articles_count')->label(__('Articles'))->counts('articles')->badge(),
                TextColumn::make('sort_order')->label(__('Sort order'))->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order', fn (ListLegalSections $livewire): bool => ! $livewire->hasTableSearch())
            ->beforeReordering(function (array $order): void {
                $keys = LegalSectionResource::getEloquentQuery()->pluck('id')->all();

                Validator::make(['order' => $order], [
                    'order' => ['required', 'array', 'size:'.count($keys)],
                    'order.*' => ['required', 'integer', 'distinct', Rule::in($keys)],
                ])->validate();
            })
            ->recordActions([ViewAction::make(), EditAction::make()]);
    }
}
