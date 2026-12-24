<?php

namespace App\Filament\Resources\Publications\Schemas;

use App\Models\Publication;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PublicationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Section::make(__('Publication information'))->columnSpan(['lg' => 2])->columns(2)->schema([
                TextEntry::make('title')->label(__('Title'))->translatable()->columnSpanFull(),
                TextEntry::make('type')->label(__('Publication type'))->badge(),
                TextEntry::make('published_at')->label(__('Publication date'))->dateTime('j M Y · H:i')->placeholder(__('Draft')),
                TextEntry::make('slug')->label(__('Slug'))->columnSpanFull(),
                TextEntry::make('summary')->label(__('Summary'))->placeholder('—')->translatable()->columnSpanFull(),
            ]),
            Section::make(__('Publication files'))->compact()->schema([
                ImageEntry::make('cover_path')->label(__('Cover image'))->disk('uploads')->visibility('public')->imageHeight(160)->placeholder('—'),
                TextEntry::make('file_path')->label(__('Publication PDF'))->badge()
                    ->state(fn (Publication $record): string => $record->downloadablePath() === null ? 'missing' : 'attached')
                    ->formatStateUsing(fn (string $state): string => __($state === 'attached' ? 'PDF attached' : 'No PDF attached'))
                    ->color(fn (string $state): string => $state === 'attached' ? 'success' : 'gray'),
            ]),
        ]);
    }
}
