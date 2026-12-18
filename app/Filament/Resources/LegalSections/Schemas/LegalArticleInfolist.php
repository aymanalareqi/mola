<?php

namespace App\Filament\Resources\LegalSections\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LegalArticleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Article information'))->columnSpanFull()->columns(2)->schema([
                TextEntry::make('number')->label(__('Article number')),
                TextEntry::make('title')->label(__('Title'))->translatable(),
                TextEntry::make('body')->label(__('Article body'))->translatable()
                    ->columnSpanFull()->extraAttributes(['class' => 'whitespace-pre-wrap']),
            ]),
        ]);
    }
}
