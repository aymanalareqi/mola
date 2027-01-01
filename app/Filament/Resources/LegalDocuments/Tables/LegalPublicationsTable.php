<?php

namespace App\Filament\Resources\LegalDocuments\Tables;

use App\Enums\LegalCatalog;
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

class LegalPublicationsTable
{
    public static function configure(Table $table, LegalCatalog $catalog): Table
    {
        $isDecision = $catalog === LegalCatalog::Decisions;
        $categoryLabel = $catalog->categoryLabel();

        return $table
            ->columns([
                TextColumn::make('title')->label(__('Title'))->translatable()->searchable(),
                TextColumn::make('document_number')->label($catalog->numberLabel())->searchable(),
                TextColumn::make($catalog->categoryRelationship().'.name')->label($categoryLabel)->badge(),
                TextColumn::make('issuingOrganization.name')->label(__('Issuing authority')),
                $isDecision
                    ? TextColumn::make('issued_on')->label(__('Issue date'))->date('Y-m-d')->sortable()
                    : TextColumn::make('issued_year')->label(__('Issue year'))->sortable(),
                IconColumn::make('published')->label(__('Published'))->boolean(),
            ])
            ->defaultSort($isDecision ? 'issued_on' : 'issued_year', 'desc')
            ->filters([
                SelectFilter::make($catalog->categoryColumn())->label($categoryLabel)
                    ->relationship($catalog->categoryRelationship(), 'name', modifyQueryUsing: fn (Builder $query): Builder => $query->where('catalog', $catalog->value))
                    ->getOptionLabelFromRecordUsing(fn (LegislationCategory|LegislationDocumentType $record): string => $record->name),
                SelectFilter::make('issuing_organization_id')->label(__('Issuing authority'))
                    ->relationship('issuingOrganization', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Organization $record): string => $record->name),
                SelectFilter::make('issued_year')->label(__('Issue year'))->options(fn (): array => LegalDocument::query()
                    ->inCatalog($catalog)->whereNotNull('issued_year')->distinct()->orderByDesc('issued_year')->pluck('issued_year', 'issued_year')->all()),
                TernaryFilter::make('published')->label(__('Published')),
            ])
            ->recordActions([ViewAction::make(), EditAction::make()]);
    }
}
