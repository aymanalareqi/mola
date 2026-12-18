<?php

namespace App\Filament\Resources\Agreements\Tables;

use App\Enums\LegalCatalog;
use App\Enums\RatificationStatus;
use App\Models\AgreementCategory;
use App\Models\AgreementType;
use App\Models\LegalDocument;
use App\Models\Organization;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class AgreementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label(__('Title'))->translatable()->searchable(),
                TextColumn::make('document_number')->label(__('Agreement number'))->searchable(),
                TextColumn::make('agreementCategory.name')->label(__('Agreement category'))->badge(),
                TextColumn::make('agreementType.name')->label(__('Agreement type'))->badge(),
                TextColumn::make('signed_year')->label(__('Signing year'))->sortable(),
                TextColumn::make('ratification_status')->label(__('Ratification status'))->badge(),
                IconColumn::make('is_active')->label(__('Published'))->boolean(),
            ])
            ->defaultSort('signed_year', 'desc')
            ->filters([
                SelectFilter::make('agreement_category_id')->label(__('Agreement category'))
                    ->relationship('agreementCategory', 'name')
                    ->getOptionLabelFromRecordUsing(fn (AgreementCategory $record): string => $record->name),
                SelectFilter::make('agreement_type_id')->label(__('Agreement type'))
                    ->relationship('agreementType', 'name')
                    ->getOptionLabelFromRecordUsing(fn (AgreementType $record): string => $record->name),
                SelectFilter::make('issuing_organization_id')->label(__('Issuing authority'))
                    ->relationship('issuingOrganization', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Organization $record): string => $record->name),
                SelectFilter::make('signed_year')->label(__('Signing year'))->options(fn (): array => LegalDocument::query()
                    ->inCatalog(LegalCatalog::Agreements)->whereNotNull('signed_year')->distinct()
                    ->orderByDesc('signed_year')->pluck('signed_year', 'signed_year')->all()),
                SelectFilter::make('ratification_status')->label(__('Ratification status'))->options(RatificationStatus::class),
                TernaryFilter::make('is_active')->label(__('Published')),
            ])
            ->recordActions([ViewAction::make(), EditAction::make()]);
    }
}
