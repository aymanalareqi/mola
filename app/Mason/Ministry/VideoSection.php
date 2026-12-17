<?php

namespace App\Mason\Ministry;

use App\Mason\MinistrySection;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;

final class VideoSection extends MinistrySection
{
    protected const string LAYOUT = 'video';

    protected const string LABEL = 'Video';

    private const string YOUTUBE_ID_PATTERN = '/\A[A-Za-z0-9_-]{11}\z/';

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
            self::titleField(),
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
                    if (($id = self::extractYouTubeId($state)) !== null) {
                        $component->state($id);
                    }
                })
                ->mutateStateForValidationUsing(fn (?string $state): ?string => self::extractYouTubeId($state) ?? $state)
                ->dehydrateStateUsing(fn (?string $state): ?string => self::extractYouTubeId($state))
                ->regex(self::YOUTUBE_ID_PATTERN)
                ->visible($isYouTube)->required($isYouTube),
        ]);
    }

    public static function youtubeEmbedUrl(mixed $id): ?string
    {
        return is_string($id) && preg_match(self::YOUTUBE_ID_PATTERN, $id) === 1
            ? 'https://www.youtube.com/embed/'.$id.'?playsinline=1'
            : null;
    }

    private static function extractYouTubeId(?string $value): ?string
    {
        $value = trim($value ?? '');

        if ($value === '' || strlen($value) > 2048) {
            return null;
        }

        if (preg_match(self::YOUTUBE_ID_PATTERN, $value) === 1) {
            return $value;
        }

        $url = parse_url(str_contains($value, '://') ? $value : 'https://'.$value);

        if ($url === false || ! in_array(strtolower($url['scheme'] ?? ''), ['http', 'https'], true)) {
            return null;
        }

        $host = strtolower($url['host'] ?? '');
        $path = $url['path'] ?? '';
        $id = null;

        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $id = ltrim($path, '/');
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'music.youtube.com', 'www.youtube-nocookie.com'], true)) {
            if ($path === '/watch') {
                parse_str($url['query'] ?? '', $query);
                $id = $query['v'] ?? null;
            } elseif (preg_match('~\A/(?:shorts|live|embed)/([^/]+)/?\z~', $path, $matches) === 1) {
                $id = $matches[1];
            }
        }

        return is_string($id) && preg_match(self::YOUTUBE_ID_PATTERN, $id) === 1 ? $id : null;
    }
}
