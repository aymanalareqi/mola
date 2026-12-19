<?php

namespace App\Filament\Resources\MediaPosts\Schemas;

use App\Models\MediaPost;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class MediaPostInfolist
{
    public static function configure(Schema $schema, string $type = MediaPost::TYPE_NEWS): Schema
    {
        $imageLabel = __('Image');
        $contentLabel = match ($type) {
            MediaPost::TYPE_EVENT => 'Event content',
            MediaPost::TYPE_PRESS_RELEASE => 'Press release content',
            MediaPost::TYPE_AWARENESS => 'Awareness message content',
            default => 'News content',
        };
        $bodyLabel = match ($type) {
            MediaPost::TYPE_EVENT => 'Event details',
            MediaPost::TYPE_AWARENESS => 'Message body',
            default => 'Article body',
        };

        return $schema->components([
            Section::make(__($contentLabel))
                ->columnSpanFull()
                ->schema([
                    TextEntry::make('title')->label(__('Title'))->translatable(),
                    ...($type === MediaPost::TYPE_EVENT ? [TextEntry::make('event_on')->label(__('Event date'))->date()->placeholder('—')] : []),
                    TextEntry::make('summary')->label(__('Summary'))->placeholder('—')->translatable(),
                    TextEntry::make('body')->label(__($bodyLabel))
                        ->placeholder('—')
                        ->formatStateUsing(fn (string $state): HtmlString => new HtmlString('<div dir="auto">'.nl2br(e($state), false).'</div>'))
                        ->translatable(),
                ]),
            ...($type === MediaPost::TYPE_PRESS_RELEASE ? [] : [
                Section::make($imageLabel)->columnSpanFull()->schema([
                    ImageEntry::make('cover_path')->label($imageLabel)->hiddenLabel()->visibility('public')->height(160),
                ]),
            ]),
            ...($type === MediaPost::TYPE_NEWS ? [
                Section::make(__('Attachments'))->columnSpanFull()->schema([
                    ImageEntry::make('news_images')->label(__('Attached images'))->disk('uploads')->visibility('public')->height(88)->placeholder('—'),
                    RepeatableEntry::make('news_videos')->label(__('Video clips'))->placeholder('—')->schema([
                        TextEntry::make('video_source')->label(__('Video source'))
                            ->formatStateUsing(fn (string $state): string => $state === 'youtube' ? 'YouTube' : __('Video file')),
                        TextEntry::make('youtube_id')->label(__('YouTube link or video ID'))->placeholder('—'),
                    ]),
                ]),
            ] : []),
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
