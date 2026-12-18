<?php

namespace App\Filament\Resources\LegalSections\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class LegalSectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->reorder())
            ->columns([
                TextColumn::make('number')->label(__('Chapter number'))->searchable()->sortable(),
                TextColumn::make('title')->label(__('Title'))->searchable()->translatable(),
                TextColumn::make('articles_count')->label(__('Articles'))->counts('articles')->badge(),
                TextColumn::make('sort_order')->label(__('Sort order'))->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order', fn (HasTable $livewire): bool => ! $livewire->hasTableSearch())
            ->beforeReordering(function (Table $table, array $order): void {
                $keys = $table->getQuery()?->pluck('id')->all() ?? [];

                Validator::make(['order' => $order], [
                    'order' => ['required', 'array', 'size:'.count($keys)],
                    'order.*' => ['required', 'integer', 'distinct', Rule::in($keys)],
                ])->validate();
            })
            ->recordActions([ViewAction::make(), EditAction::make()]);
    }
}
