<?php

namespace App\Filament\Resources\LibraryItems\Schemas;

use App\Models\LibraryItem;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LibraryItemInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Reference information'))->columnSpanFull()->columns(2)->schema([
                TextEntry::make('title')->label(__('Title'))->translatable(),
                TextEntry::make('slug')->label(__('Slug')),
                TextEntry::make('category.name')->label(__('Library category'))->badge(),
                TextEntry::make('organization.name')->label(__('Organization'))->placeholder('—'),
                TextEntry::make('author_name')->label(__('Author'))->placeholder('—')->translatable(),
                TextEntry::make('subject')->label(__('Subject'))->placeholder('—')->translatable(),
                TextEntry::make('publication_year')->label(__('Publication year'))->placeholder('—'),
                TextEntry::make('summary')->label(__('Summary'))->placeholder('—')->translatable(),
            ]),
            Section::make(__('Reference files'))->columnSpanFull()->columns(2)->schema([
                ImageEntry::make('cover_path')->label(__('Cover image'))->disk('uploads')->visibility('public')->placeholder('—'),
                IconEntry::make('file_path')->label(__('Reference PDF'))
                    ->state(fn (LibraryItem $record): bool => filled($record->file_path))->boolean(),
            ]),
            Section::make(__('Publication date'))->columnSpanFull()->schema([
                TextEntry::make('published_at')->label(__('Publication date'))->dateTime()->placeholder(__('Draft')),
            ]),
        ]);
    }
}
