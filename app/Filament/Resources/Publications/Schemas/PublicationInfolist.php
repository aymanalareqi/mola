<?php

namespace App\Filament\Resources\Publications\Schemas;

use App\Models\Publication;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PublicationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Publication information'))->columnSpanFull()->columns(2)->schema([
                TextEntry::make('type')->label(__('Publication type'))->badge(),
                TextEntry::make('slug')->label(__('Slug')),
                TextEntry::make('title')->label(__('Title'))->translatable(),
                TextEntry::make('summary')->label(__('Summary'))->placeholder('—')->translatable(),
                ImageEntry::make('cover_path')->label(__('Cover image'))->disk('uploads')->visibility('public')->placeholder('—'),
                IconEntry::make('file_path')->label(__('Publication PDF'))
                    ->state(fn (Publication $record): bool => filled($record->file_path))->boolean(),
            ]),
            Section::make(__('Publication date'))->columnSpanFull()->schema([
                TextEntry::make('published_at')->label(__('Publication date'))->dateTime()->placeholder(__('Draft')),
            ]),
        ]);
    }
}
