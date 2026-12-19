<?php

namespace App\Filament\Resources\MediaPosts\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MediaPostInfolist
{
    public static function configure(Schema $schema, bool $event = false, bool $press = false): Schema
    {
        return $schema->components([
            Section::make(__($press ? 'Press release content' : ($event ? 'Event content' : 'News content')))
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextEntry::make('title')->label(__('Title'))->translatable(),
                    TextEntry::make('slug')->label(__('Slug')),
                    TextEntry::make('summary')->label(__('Summary'))->translatable(),
                    ...($press ? [] : [ImageEntry::make('cover_path')->label(__('Image'))->visibility('public')]),
                    ...($event ? [TextEntry::make('event_on')->label(__('Event date'))->date()->placeholder('—')] : []),
                    TextEntry::make('body')->label(__($event ? 'Event details' : 'Article body'))->translatable()
                        ->columnSpanFull()->extraAttributes(['class' => 'whitespace-pre-wrap']),
                ]),
            Section::make(__('Publication'))
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextEntry::make('status')->label(__('Status'))->badge(),
                    TextEntry::make('published_at')->label(__('Publication date'))->dateTime()->placeholder('—'),
                ]),
        ]);
    }
}
