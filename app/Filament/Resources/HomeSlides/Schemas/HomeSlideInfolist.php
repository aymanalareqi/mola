<?php

namespace App\Filament\Resources\HomeSlides\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HomeSlideInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Slide content'))
                ->columnSpanFull()
                ->schema([
                    TextEntry::make('title')->label(__('Title'))->translatable(),
                    TextEntry::make('summary')->label(__('Summary'))->translatable(),
                    ImageEntry::make('image_path')->label(__('Image'))->disk('public')->visibility('public'),
                    TextEntry::make('action_label')->label(__('Button label'))->translatable(),
                    TextEntry::make('action_url')->label(__('Button URL'))->placeholder('—'),
                ]),
            Section::make(__('Slide settings'))
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextEntry::make('sort_order')->label(__('Sort order')),
                    IconEntry::make('is_active')->label(__('Active'))->boolean(),
                ]),
        ]);
    }
}
