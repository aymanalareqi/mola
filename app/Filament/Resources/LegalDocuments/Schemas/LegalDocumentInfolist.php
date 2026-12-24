<?php

namespace App\Filament\Resources\LegalDocuments\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LegalDocumentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Section::make(__('Document information'))->columnSpan(['lg' => 2])->schema([
                TextEntry::make('title')->label(__('Title'))->translatable(),
                TextEntry::make('summary')->label(__('Summary'))->placeholder('—')->translatable(),
            ]),
            Section::make(__('Publication'))->compact()->schema([
                IconEntry::make('published')->label(__('Published'))->boolean(),
                TextEntry::make('pdf_path')->label(__('PDF file'))->formatStateUsing(fn (string $state): string => basename($state))
                    ->placeholder(__('No PDF attached')),
            ]),
        ]);
    }
}
