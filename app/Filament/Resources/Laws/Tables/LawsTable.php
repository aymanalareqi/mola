<?php

namespace App\Filament\Resources\Laws\Tables;

use App\Models\LawCategory;
use App\Models\LegalDocument;
use App\Models\Organization;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class LawsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label(__('Title'))->translatable()->searchable(),
                TextColumn::make('document_number')->label(__('Law number'))->searchable(),
                TextColumn::make('lawCategory.name')->label(__('Law category'))->badge(),
                TextColumn::make('issuingOrganization.name')->label(__('Issuing authority')),
                TextColumn::make('issued_year')->label(__('Issue year'))->sortable(),
                IconColumn::make('is_active')->label(__('Published'))->boolean(),
            ])
            ->defaultSort('issued_year', 'desc')
            ->filters([
                SelectFilter::make('law_category_id')->label(__('Law category'))
                    ->relationship('lawCategory', 'name')
                    ->getOptionLabelFromRecordUsing(fn (LawCategory $record): string => $record->name),
                SelectFilter::make('issuing_organization_id')->label(__('Issuing authority'))
                    ->relationship('issuingOrganization', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Organization $record): string => $record->name),
                SelectFilter::make('issued_year')->label(__('Issue year'))->options(fn (): array => LegalDocument::query()
                    ->laws()->whereNotNull('issued_year')->distinct()->orderByDesc('issued_year')->pluck('issued_year', 'issued_year')->all()),
                TernaryFilter::make('is_active')->label(__('Published')),
            ])
            ->recordActions([ViewAction::make(), EditAction::make()]);
    }
}
