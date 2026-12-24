<?php

namespace App\Filament\Resources\LibraryItems\Schemas;

use App\Models\LibraryItem;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LibraryItemInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Section::make(__('Reference information'))->columnSpan(['lg' => 2])->columns(2)->schema([
                TextEntry::make('title')->label(__('Title'))->columnSpanFull()->translatable(),
                TextEntry::make('slug')->label(__('Slug'))->columnSpanFull(),
                TextEntry::make('category.name')->label(__('Library category'))->badge(),
                TextEntry::make('organization.name')->label(__('Organization'))->placeholder('—'),
                TextEntry::make('author_name')->label(__('Author'))->placeholder('—')->translatable(),
                TextEntry::make('subject')->label(__('Subject'))->placeholder('—')->translatable(),
                TextEntry::make('publication_year')->label(__('Publication year'))->placeholder('—'),
                TextEntry::make('published_at')->label(__('Publication date'))->dateTime('j M Y · H:i')->placeholder(__('Draft')),
                TextEntry::make('summary')->label(__('Summary'))->columnSpanFull()->placeholder('—')->translatable(),
            ]),
            Section::make(__('Reference files'))->compact()->schema([
                ImageEntry::make('cover_path')->label(__('Cover image'))->disk('uploads')->visibility('public')->imageHeight(160)->placeholder('—'),
                TextEntry::make('file_path')->label(__('Reference PDF'))->badge()
                    ->state(fn (LibraryItem $record): string => $record->downloadablePath() === null ? 'missing' : 'attached')
                    ->formatStateUsing(fn (string $state): string => __($state === 'attached' ? 'PDF attached' : 'No PDF attached'))
                    ->color(fn (string $state): string => $state === 'attached' ? 'success' : 'gray'),
            ]),
        ]);
    }
}
