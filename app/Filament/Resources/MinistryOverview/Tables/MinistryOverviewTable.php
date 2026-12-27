<?php

namespace App\Filament\Resources\MinistryOverview\Tables;

use App\Filament\Resources\MinistryOverview\MinistryOverviewResource;
use App\Filament\Resources\MinistryOverview\Pages\ListMinistryOverview;
use App\Models\ContentPage;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Indicator;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class MinistryOverviewTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('icon_path')->label(__('Page icon'))->visibility('public')->imageSize(32),
                TextColumn::make('title')->label(__('Title'))->searchable()->translatable(),
                TextColumn::make('slug')->label(__('Permalink'))->searchable()
                    ->formatStateUsing(fn (ContentPage $record): string => $record->publicPath())
                    ->extraAttributes(['dir' => 'ltr'])->wrap(),
                TextColumn::make('sort_order')->label(__('Sort order'))->sortable(),
                IconColumn::make('published')->label(__('Published'))->boolean(),
                TextColumn::make('created_at')->label(__('Creation date'))->dateTime()->sortable(),
                TextColumn::make('updated_at')->label(__('Last updated'))->dateTime()->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order', fn (ListMinistryOverview $livewire): bool => ! $livewire->hasTableSearch() && ! $livewire->getTable()->isFiltered())
            ->beforeReordering(function (array $order): void {
                $keys = MinistryOverviewResource::getEloquentQuery()->pluck('id')->all();

                Validator::make(['order' => $order], [
                    'order' => ['required', 'array', 'size:'.count($keys)],
                    'order.*' => ['required', 'integer', 'distinct', Rule::in($keys)],
                ])->validate();
            })
            ->filters([
                TernaryFilter::make('published')
                    ->label(__('Status'))
                    ->trueLabel(__('Published'))
                    ->falseLabel(__('Unpublished')),
                Filter::make('created_at')
                    ->label(__('Creation period'))
                    ->schema([
                        DatePicker::make('from')->label(__('From date')),
                        DatePicker::make('until')->label(__('To date')),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '>=', $date))
                        ->when($data['until'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '<=', $date)))
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];

                        if (filled($data['from'] ?? null)) {
                            $indicators[] = Indicator::make(__('Created from :date', ['date' => $data['from']]))->removeField('from');
                        }

                        if (filled($data['until'] ?? null)) {
                            $indicators[] = Indicator::make(__('Created until :date', ['date' => $data['until']]))->removeField('until');
                        }

                        return $indicators;
                    }),
            ])
            ->recordActions([ViewAction::make(), EditAction::make()]);
    }
}
