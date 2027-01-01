<?php

namespace App\Mason\Ministry;

use App\Mason\MinistrySection;
use App\Support\YouTube;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;

final class VideoSection extends MinistrySection
{
    protected const string LAYOUT = 'video';

    protected const string LABEL = 'Video';

    public static function configureBrickAction(Action $action): Action
    {
        $arguments = $action->getArguments();
        $inserting = ($arguments['mode'] ?? null) === 'insert';
        $requiresSource = $inserting
            || filled($arguments['config']['video'] ?? null)
            || filled($arguments['config']['youtube_id'] ?? null);
        $isUpload = fn (Get $get): bool => $get('video_source') === 'upload';
        $isYouTube = fn (Get $get): bool => $get('video_source') === 'youtube';

        return $action->schema([
            self::legacyTitle(),
            self::imageField(),
            Select::make('video_source')->label(__('Video source'))->options([
                'upload' => __('Upload a video'),
                'youtube' => 'YouTube',
            ])->default($inserting ? 'upload' : null)->required($requiresSource)->live(),
            FileUpload::make('video')->label(__('Video file'))->directory('content-pages/video')
                ->visibility('public')->acceptedFileTypes(['video/mp4', 'video/webm'])
                ->maxSize(12288)->previewable(false)->preventFilePathTampering(allowFilePathUsing: self::isSavedMediaPath(...))
                ->visible($isUpload)->required($isUpload),
            TextInput::make('youtube_id')->label(__('YouTube link or video ID'))
                ->helperText(__('Paste a YouTube link to extract the video ID automatically.'))
                ->extraInputAttributes(['dir' => 'ltr'])
                ->live(onBlur: true)
                ->afterStateUpdated(function (TextInput $component, ?string $state): void {
                    if (($id = YouTube::extractId($state)) !== null) {
                        $component->state($id);
                    }
                })
                ->mutateStateForValidationUsing(fn (?string $state): ?string => YouTube::extractId($state) ?? $state)
                ->dehydrateStateUsing(fn (?string $state): ?string => YouTube::extractId($state))
                ->regex(YouTube::YOUTUBE_ID_PATTERN)
                ->visible($isYouTube)->required($isYouTube),
        ]);
    }

    public static function youtubeEmbedUrl(mixed $id): ?string
    {
        return YouTube::embedUrl($id);
    }
}
