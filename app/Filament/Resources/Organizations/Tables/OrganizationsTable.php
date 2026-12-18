<?php

namespace App\Filament\Resources\Organizations\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrganizationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label(__('Name'))->translatable()->searchable(),
                TextColumn::make('legal_documents_count')->label(__('Linked documents'))->counts('legalDocuments')->badge()->sortable(),
                TextColumn::make('agreements_count')->label(__('Agreements as party'))->counts('agreements')->badge()->sortable(),
                TextColumn::make('treaties_count')->label(__('Treaties as party'))->counts('treaties')->badge()->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([ViewAction::make(), EditAction::make(), DeleteAction::make()]);
    }
}
