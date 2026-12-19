<?php

namespace App\Filament\Schemas;

use App\Support\YouTube;
use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;

final class VideoSourceFields
{
    /** @return array{Radio, FileUpload, TextInput} */
    public static function make(string $directory, ?Closure $allowFilePathUsing = null): array
    {
        $upload = fn (Get $get): bool => $get('video_source') === 'upload';
        $youtube = fn (Get $get): bool => $get('video_source') === 'youtube';

        return [
            Radio::make('video_source')->label(__('Video source'))->hiddenLabel()->options([
                'upload' => __('Upload a video'),
                'youtube' => 'YouTube',
            ])->inline()->default('upload')->required()->live(),
            FileUpload::make('video_path')->label(__('Video file'))->disk('local')->directory($directory)
                ->visibility('private')->acceptedFileTypes(['video/mp4', 'video/webm'])->maxSize(12288)
                ->helperText(__('Upload an MP4 or WebM file up to 12 MB.'))
                ->previewable(false)->preventFilePathTampering(allowFilePathUsing: $allowFilePathUsing)
                ->visible($upload)->required($upload),
            TextInput::make('youtube_id')->label(__('YouTube link or video ID'))
                ->helperText(__('Paste a YouTube link to extract the video ID automatically.'))
                ->extraInputAttributes(['dir' => 'ltr'])->live(onBlur: true)
                ->afterStateUpdated(function (TextInput $component, ?string $state): void {
                    if (($id = YouTube::extractId($state)) !== null) {
                        $component->state($id);
                    }
                })
                ->mutateStateForValidationUsing(fn (?string $state): ?string => YouTube::extractId($state) ?? $state)
                ->dehydrateStateUsing(fn (?string $state): ?string => YouTube::extractId($state))
                ->regex(YouTube::YOUTUBE_ID_PATTERN)->visible($youtube)->required($youtube),
        ];
    }
}
