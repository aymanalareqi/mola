<?php

namespace App\Filament\Resources\LegalDocuments\Tables;

use App\Enums\LegalCatalog;
use App\Enums\RatificationStatus;
use App\Models\LegalDocument;
use App\Models\LegislationCategory;
use App\Models\LegislationDocumentType;
use App\Models\Organization;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class InternationalInstrumentsTable
{
    public static function configure(Table $table, LegalCatalog $catalog): Table
    {
        $isTreaty = $catalog === LegalCatalog::Treaties;

        return $table
            ->columns([
                TextColumn::make('title')->label(__('Title'))->translatable()->searchable(),
                TextColumn::make('document_number')->label(__($isTreaty ? 'Treaty number' : 'Agreement number'))->searchable(),
                TextColumn::make($catalog->categoryRelationship().'.name')->label(__($isTreaty ? 'Treaty category' : 'Agreement category'))->badge(),
                TextColumn::make($catalog->typeRelationship().'.name')->label(__($isTreaty ? 'Treaty type' : 'Agreement type'))->badge(),
                TextColumn::make('signed_year')->label(__('Signing year'))->sortable(),
                TextColumn::make('ratification_status')->label(__('Ratification status'))->badge(),
                IconColumn::make('published')->label(__('Published'))->boolean(),
            ])
            ->defaultSort('signed_year', 'desc')
            ->filters([
                SelectFilter::make($catalog->categoryColumn())->label(__($isTreaty ? 'Treaty category' : 'Agreement category'))
                    ->relationship($catalog->categoryRelationship(), 'name', modifyQueryUsing: fn (Builder $query): Builder => $query->where('catalog', $catalog->value))
                    ->getOptionLabelFromRecordUsing(fn (LegislationCategory $record): string => $record->name),
                SelectFilter::make($catalog->typeColumn())->label(__($isTreaty ? 'Treaty type' : 'Agreement type'))
                    ->relationship($catalog->typeRelationship(), 'name', modifyQueryUsing: fn (Builder $query): Builder => $query->where('catalog', $catalog->value))
                    ->getOptionLabelFromRecordUsing(fn (LegislationDocumentType $record): string => $record->name),
                SelectFilter::make('issuing_organization_id')->label(__('Issuing authority'))
                    ->relationship('issuingOrganization', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Organization $record): string => $record->name),
                SelectFilter::make('signed_year')->label(__('Signing year'))->options(fn (): array => LegalDocument::query()
                    ->inCatalog($catalog)->whereNotNull('signed_year')->distinct()
                    ->orderByDesc('signed_year')->pluck('signed_year', 'signed_year')->all()),
                SelectFilter::make('ratification_status')->label(__('Ratification status'))->options(RatificationStatus::class),
                TernaryFilter::make('published')->label(__('Published')),
            ])
            ->recordActions([ViewAction::make(), EditAction::make()]);
    }
}
