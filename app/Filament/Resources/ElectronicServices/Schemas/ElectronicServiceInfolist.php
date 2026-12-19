<?php

namespace App\Filament\Resources\ElectronicServices\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ElectronicServiceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Service information'))->columnSpanFull()->columns(2)->schema([
                TextEntry::make('title')->label(__('Title'))->translatable(),
                TextEntry::make('slug')->label(__('Permalink')),
                TextEntry::make('summary')->label(__('Summary'))->translatable()->columnSpanFull(),
                TextEntry::make('description')->label(__('Description'))->translatable()->columnSpanFull(),
                ImageEntry::make('icon_path')->label(__('Icon'))->disk('uploads')->visibility('public')->imageSize(56),
                ImageEntry::make('cover_path')->label(__('Cover image'))->disk('uploads')->visibility('public')->imageHeight(120),
            ]),
            Section::make(__('Publication'))->columnSpanFull()->columns(2)->schema([
                TextEntry::make('sort_order')->label(__('Sort order')),
                IconEntry::make('is_active')->label(__('Published'))->boolean(),
            ]),
        ]);
    }
}
