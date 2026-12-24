<?php

namespace App\Filament\Resources\HomeQuickLinks\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HomeQuickLinkInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Section::make(__('Quick link content'))
                ->columnSpan(['lg' => 2])
                ->schema([
                    TextEntry::make('title')->label(__('Title'))->translatable(),
                    TextEntry::make('description')->label(__('Description'))->translatable(),
                    TextEntry::make('target_url')->label(__('Destination URL'))->placeholder('—'),
                ]),
            Section::make(__('Quick link settings'))
                ->compact()
                ->schema([
                    ImageEntry::make('icon_path')->label(__('Icon'))->visibility('public')->imageSize(48),
                    TextEntry::make('sort_order')->label(__('Sort order')),
                    IconEntry::make('published')->label(__('Published'))->boolean(),
                ]),
        ]);
    }
}
