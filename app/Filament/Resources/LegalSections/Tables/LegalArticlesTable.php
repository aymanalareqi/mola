<?php

namespace App\Filament\Resources\LegalSections\Tables;

use App\Filament\Resources\LegalSections\Resources\LegalArticles\LegalArticleResource;
use App\Models\LegalArticle;
use App\Models\LegalSection;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LegalArticlesTable
{
    public static function configure(Table $table, LegalSection $chapter): Table
    {
        return $table
            ->modelLabel(__('Article'))->pluralModelLabel(__('Articles'))
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->reorder())
            ->columns([
                TextColumn::make('number')->label(__('Article number'))->searchable()->sortable(),
                TextColumn::make('title')->label(__('Title'))->searchable()->translatable(),
                TextColumn::make('body_text')->label(__('Article body'))->limit(80)->searchable()->translatable(),
            ])
            ->defaultSort('number')
            ->headerActions([
                CreateAction::make()->url(fn (): string => LegalArticleResource::getUrl('create', ['section' => $chapter])),
            ])
            ->recordActions([
                ViewAction::make()->url(fn (LegalArticle $record): string => LegalArticleResource::getUrl('view', ['section' => $chapter, 'record' => $record])),
                EditAction::make()->url(fn (LegalArticle $record): string => LegalArticleResource::getUrl('edit', ['section' => $chapter, 'record' => $record])),
                DeleteAction::make(),
            ]);
    }
}
