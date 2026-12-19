<?php

namespace App\Filament\Resources\MediaGallery\Schemas;

use App\Models\GalleryVideo;
use App\Support\YouTube;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class GalleryForm
{
    public static function configure(Schema $schema, bool $video): Schema
    {
        return $schema->components([
            Section::make(__($video ? 'Video information' : 'Album information'))->columnSpanFull()->columns(2)->schema([
                TextInput::make('title')->label(__('Title'))->maxLength(255)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                TextInput::make('slug')->label(__('Slug'))->required()->maxLength(150)
                    ->regex('/\A[\pL\pN]+(?:-[\pL\pN]+)*\z/u')->unique(ignoreRecord: true),
                Textarea::make('description')->label(__('Description'))->maxLength(10000)->rows(5)->translatable(),
                self::image($video ? 'thumbnail_path' : 'cover_path', $video ? __('Thumbnail') : __('Cover image'),
                    $video ? 'media/videos/thumbnails' : 'media/albums/covers'),
            ]),
            $video ? self::videoSource() : self::photos(),
            Section::make(__('Publication'))->columnSpanFull()->schema([
                DateTimePicker::make('published_at')->label(__('Publication date'))->seconds(false)
                    ->helperText(__('Leave the publication date blank to save as a draft.')),
            ]),
        ]);
    }

    private static function photos(): Section
    {
        return Section::make(__('Album photos'))->columnSpanFull()->schema([
            Repeater::make('photos')->hiddenLabel()->relationship()->orderColumn('sort_order')->minItems(1)->defaultItems(1)
                ->columns(2)->schema([
                    self::photoUpload()->columnSpanFull(),
                    TextInput::make('alt_text')->label(__('Alternative text'))->maxLength(255)->translatable(),
                    TextInput::make('caption')->label(__('Caption'))->maxLength(255)->translatable(),
                ]),
        ]);
    }

    private static function photoUpload(): FileUpload
    {
        // The repeater validates newly stored photos again before saving its relationships.
        return self::image('image_path', __('Image'), 'media/albums/photos')
            ->saveUploadedFileUsing(static function (FileUpload $component, TemporaryUploadedFile $file): ?string {
                $path = $component->saveUploadedFile($file);

                if ($path !== null) {
                    request()->attributes->set('gallery-photo-upload.'.$component->getStatePath(), $path);
                }

                return $path;
            })
            ->preventFilePathTampering(allowFilePathUsing: static fn (FileUpload $component, string $file): bool => request()->attributes->get('gallery-photo-upload.'.$component->getStatePath()) === $file
            );
    }

    private static function videoSource(): Section
    {
        $upload = fn (Get $get): bool => $get('video_source') === 'upload';
        $youtube = fn (Get $get): bool => $get('video_source') === 'youtube';

        return Section::make(__('Video source'))->columnSpanFull()->schema([
            Radio::make('video_source')->label(__('Video source'))->hiddenLabel()->options([
                'upload' => __('Upload a video'),
                'youtube' => 'YouTube',
            ])->inline()->default('upload')
                ->afterStateHydrated(fn (Radio $component, ?GalleryVideo $record) => $component->state(filled($record?->youtube_id) ? 'youtube' : 'upload'))
                ->required()->live()->saved(false),
            FileUpload::make('video_path')->label(__('Video file'))->disk('local')->directory(GalleryVideo::FILE_DIRECTORY)
                ->visibility('private')->acceptedFileTypes(['video/mp4', 'video/webm'])->maxSize(12288)
                ->helperText(__('Upload an MP4 or WebM file up to 12 MB.'))
                ->previewable(false)->preventFilePathTampering()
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
        ]);
    }

    private static function image(string $name, string $label, string $directory): FileUpload
    {
        return FileUpload::make($name)->label($label)->disk('uploads')->directory($directory)->visibility('public')
            ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(5120)
            ->preventFilePathTampering()->required();
    }
}
