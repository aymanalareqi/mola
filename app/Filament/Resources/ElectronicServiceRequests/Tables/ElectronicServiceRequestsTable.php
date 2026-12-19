<?php

namespace App\Filament\Resources\ElectronicServiceRequests\Tables;

use App\Enums\ServiceRequestStatus;
use App\Models\ElectronicServiceRequest;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ElectronicServiceRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table->modifyQueryUsing(fn (Builder $query) => $query->with('service'))
            ->defaultSort('created_at', 'desc')->columns([
                TextColumn::make('service_title')->label(__('Electronic service'))
                    ->state(fn (ElectronicServiceRequest $record): string => $record->serviceTitle()),
                TextColumn::make('full_name')->label(__('Full name'))->searchable(),
                TextColumn::make('email')->label(__('Email address'))->searchable(),
                TextColumn::make('subject')->label(__('Subject'))->searchable()->limit(70),
                TextColumn::make('status')->label(__('Status'))->badge(),
                TextColumn::make('created_at')->label(__('Received at'))->dateTime()->sortable(),
            ])->filters([
                SelectFilter::make('status')->label(__('Status'))->options(ServiceRequestStatus::class),
                Filter::make('received_at')->label(__('Received at'))->schema([
                    DatePicker::make('from')->label(__('From date')),
                    DatePicker::make('until')->label(__('To date')),
                ])->query(fn (Builder $query, array $data): Builder => $query
                    ->when($data['from'] ?? null, fn (Builder $query, string $from) => $query->whereDate('created_at', '>=', $from))
                    ->when($data['until'] ?? null, fn (Builder $query, string $until) => $query->whereDate('created_at', '<=', $until))),
            ])->recordActions([
                ViewAction::make(),
            ]);
    }
}
