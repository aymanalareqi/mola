<?php

namespace App\Filament\Resources\ContactMessages\Tables;

use App\Enums\ContactSubject;
use App\Models\ContactMessage;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ContactMessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            TextColumn::make('full_name')->label(__('Full name'))->searchable(),
            TextColumn::make('email')->label(__('Email address'))->searchable(),
            TextColumn::make('subject')->label(__('Subject'))->badge(),
            TextColumn::make('review_status')->label(__('Status'))->badge()
                ->state(fn (ContactMessage $record): string => $record->handled_at === null ? __('Awaiting review') : __('Reviewed'))
                ->color(fn (ContactMessage $record): string => $record->handled_at === null ? 'warning' : 'success'),
            TextColumn::make('created_at')->label(__('Received at'))->dateTime()->sortable(),
        ])->filters([
            SelectFilter::make('subject')->label(__('Subject'))->options(ContactSubject::class),
            TernaryFilter::make('handled_at')->label(__('Status'))->nullable()
                ->trueLabel(__('Reviewed'))->falseLabel(__('Awaiting review')),
        ])->recordActions([
            ViewAction::make(),
        ]);
    }
}
