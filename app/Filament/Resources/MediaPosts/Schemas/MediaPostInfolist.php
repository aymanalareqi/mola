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

        return $schema->columns(['lg' => 3])->components([
            Section::make(__($contentLabel))
                ->columnSpan(['lg' => 2])
                ->schema([
                    TextEntry::make('title')->label(__('Title'))->translatable(),
                    ...($type === MediaPost::TYPE_EVENT ? [TextEntry::make('event_on')->label(__('Event date'))->date()->placeholder('—')] : []),
                    TextEntry::make('summary')->label(__('Summary'))->placeholder('—')->translatable(),
                    TextEntry::make('body')->label(__($bodyLabel))
                        ->placeholder('—')
                        ->formatStateUsing(fn (string $state): HtmlString => new HtmlString('<div dir="auto">'.nl2br(e($state), false).'</div>'))
                        ->translatable(),
                ]),
            Section::make(__('Publication'))->compact()->schema([
                TextEntry::make('status')->label(__('Status'))->badge(),
                TextEntry::make('published_at')->label(__('Publication date'))->dateTime('j M Y · H:i')->placeholder('—'),
                TextEntry::make('slug')->label(__('Slug')),
                ...($type === MediaPost::TYPE_PRESS_RELEASE ? [] : [
                    ImageEntry::make('cover_path')->label($imageLabel)->visibility('public')->height(160),
                ]),
            ]),
            ...($type === MediaPost::TYPE_NEWS ? [
                Section::make(__('Attachments'))->columnSpanFull()
                    ->visible(fn (MediaPost $record): bool => filled($record->news_images) || filled($record->news_videos))
                    ->schema([
                        ImageEntry::make('news_images')->label(__('Attached images'))->disk('uploads')->visibility('public')->height(88)->placeholder('—'),
                        RepeatableEntry::make('news_videos')->label(__('Video clips'))->placeholder('—')->schema([
                            TextEntry::make('video_source')->label(__('Video source'))
                                ->formatStateUsing(fn (string $state): string => $state === 'youtube' ? 'YouTube' : __('Video file')),
                            TextEntry::make('youtube_id')->label(__('YouTube link or video ID'))->placeholder('—'),
                        ]),
                    ]),
            ] : []),
        ]);
    }
}
