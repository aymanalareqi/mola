<?php

namespace App\Filament\Resources\MediaPosts\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class MediaPostInfolist
{
    public static function configure(Schema $schema, bool $event = false, bool $press = false): Schema
    {
        $imageLabel = __('Image');

        return $schema->components([
            Section::make(__($press ? 'Press release content' : ($event ? 'Event content' : 'News content')))
                ->columnSpanFull()
                ->schema([
                    TextEntry::make('title')->label(__('Title'))->translatable(),
                    ...($event ? [TextEntry::make('event_on')->label(__('Event date'))->date()->placeholder('—')] : []),
                    TextEntry::make('summary')->label(__('Summary'))->placeholder('—')->translatable(),
                    TextEntry::make('body')->label(__($event ? 'Event details' : 'Article body'))
                        ->placeholder('—')
                        ->formatStateUsing(fn (string $state): HtmlString => new HtmlString('<div dir="auto">'.nl2br(e($state), false).'</div>'))
                        ->translatable(),
                ]),
            ...($press ? [] : [
                Section::make($imageLabel)->columnSpanFull()->schema([
                    ImageEntry::make('cover_path')->label($imageLabel)->hiddenLabel()->visibility('public')->height(160),
                ]),
            ]),
            ...($event || $press ? [] : [
                Section::make(__('Attachments'))->columnSpanFull()->schema([
                    ImageEntry::make('news_images')->label(__('Attached images'))->disk('uploads')->visibility('public')->height(88)->placeholder('—'),
                    RepeatableEntry::make('news_videos')->label(__('Video clips'))->placeholder('—')->schema([
                        TextEntry::make('video_source')->label(__('Video source'))
                            ->formatStateUsing(fn (string $state): string => $state === 'youtube' ? 'YouTube' : __('Video file')),
                        TextEntry::make('youtube_id')->label(__('YouTube link or video ID'))->placeholder('—'),
                    ]),
                ]),
            ]),
            Section::make(__('Publication'))
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextEntry::make('slug')->label(__('Slug'))->columnSpanFull(),
                    TextEntry::make('status')->label(__('Status'))->badge(),
                    TextEntry::make('published_at')->label(__('Publication date'))->dateTime()->placeholder('—'),
                ]),
        ]);
    }
}
