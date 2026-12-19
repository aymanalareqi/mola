<?php

namespace App\Filament\Resources\MediaPosts\Schemas;

use App\Enums\MediaPostStatus;
use App\Filament\Schemas\VideoSourceFields;
use App\Models\MediaPost;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class MediaPostForm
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
        $imageDirectory = match ($type) {
            MediaPost::TYPE_EVENT => 'events',
            MediaPost::TYPE_AWARENESS => 'awareness',
            default => 'news',
        };

        return $schema->components([
            Section::make(__($contentLabel))
                ->columnSpanFull()
                ->schema([
                    TextInput::make('title')->label(__('Title'))->maxLength(255)
                        ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                    ...($type === MediaPost::TYPE_EVENT ? [DatePicker::make('event_on')->label(__('Event date'))] : []),
                    Textarea::make('summary')->label(__('Summary'))->rows(3)->maxLength(2000)->translatable(),
                    Textarea::make('body')->label(__($bodyLabel))->rows(6)
                        ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                ]),
            ...($type === MediaPost::TYPE_PRESS_RELEASE ? [] : [
                Section::make($imageLabel)->columnSpanFull()->schema([
                    FileUpload::make('cover_path')->label($imageLabel)->hiddenLabel()->directory($imageDirectory)
                        ->visibility('public')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->imagePreviewHeight('160')
                        ->maxSize(5120)->preventFilePathTampering()->required(),
                ]),
            ]),
            ...($type === MediaPost::TYPE_NEWS ? [self::attachments()] : []),
            Section::make(__('Publication'))
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextInput::make('slug')->label(__('Slug'))->maxLength(150)
                        ->regex('/\A[\pL\pN]+(?:-[\pL\pN]+)*\z/u')
                        ->required()->unique(ignoreRecord: true)->columnSpanFull(),
                    Select::make('status')->label(__('Status'))->options(MediaPostStatus::class)
                        ->rule(Rule::enum(MediaPostStatus::class))->default(MediaPostStatus::Draft->value)->required()->live(),
                    DateTimePicker::make('published_at')->label(__('Publication date'))->seconds(false)
                        ->required(fn (Get $get): bool => in_array($get('status'), [MediaPostStatus::Published, MediaPostStatus::Published->value], true)),
                ]),
        ]);
    }

    private static function attachments(): Section
    {
        return Section::make(__('Attachments'))->columnSpanFull()->schema([
            FileUpload::make('news_images')->label(__('Attached images'))->disk('uploads')
                ->directory(MediaPost::NEWS_IMAGE_DIRECTORY)->visibility('public')->multiple()->reorderable()->appendFiles()
                ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->imagePreviewHeight('100')->maxSize(5120)->preventFilePathTampering(),
            Repeater::make('news_videos')->label(__('Video clips'))->addActionLabel(__('Add video'))
                ->defaultItems(0)->collapsible()->reorderableWithButtons()
                ->schema(VideoSourceFields::make(
                    MediaPost::NEWS_VIDEO_DIRECTORY,
                    allowFilePathUsing: fn (?MediaPost $record, string $file): bool => in_array($file, array_column($record?->getOriginal('news_videos') ?? [], 'video_path'), true),
                )),
        ]);
    }
}
