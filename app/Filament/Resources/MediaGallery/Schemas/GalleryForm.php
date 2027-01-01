<?php

namespace App\Filament\Resources\MediaGallery\Schemas;

use App\Enums\MediaPostStatus;
use App\Filament\Forms\Components\AppRichEditor;
use App\Filament\Forms\Components\SeoSection;
use App\Filament\Schemas\VideoSourceFields;
use App\Models\GalleryVideo;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class GalleryForm
{
    public static function configure(Schema $schema, bool $video): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Group::make()->columnSpan(['lg' => 2])->schema([
                Section::make(__($video ? 'Video information' : 'Album information'))->schema([
                    TextInput::make('title')->label(__('Title'))->maxLength(255)
                        ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                    AppRichEditor::make('description')->basic()->label(__('Description'))->maxLength(10000)->translatable(),
                ]),
                ...($video ? [self::videoSource()] : []),
            ]),
            Section::make(__('Publication'))->compact()->schema([
                Select::make('status')->label(__('Status'))->options(MediaPostStatus::class)
                    ->rule(Rule::enum(MediaPostStatus::class))->default(MediaPostStatus::Draft->value)->required()->live(),
                DateTimePicker::make('published_at')->label(__('Publication date'))->seconds(false)
                    ->required(fn (Get $get): bool => in_array($get('status'), [MediaPostStatus::Published, MediaPostStatus::Published->value], true)),
                TextInput::make('slug')->label(__('Slug'))->required()->maxLength(150)
                    ->regex('/\A[\pL\pN]+(?:-[\pL\pN]+)*\z/u')->unique(ignoreRecord: true),
                self::image($video ? 'thumbnail_path' : 'cover_path', $video ? __('Thumbnail') : __('Cover image'),
                    $video ? 'media/videos/thumbnails' : 'media/albums/covers')->imagePreviewHeight('160'),
            ]),
            ...($video ? [] : [self::photos()]),
            SeoSection::make(),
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
        [$source, $upload, $youtube] = VideoSourceFields::make(GalleryVideo::FILE_DIRECTORY);

        $source->afterStateHydrated(fn (Radio $component, ?GalleryVideo $record) => $component->state(filled($record?->youtube_id) ? 'youtube' : 'upload'))
            ->saved(false);

        return Section::make(__('Video source'))->columnSpanFull()->schema([$source, $upload, $youtube]);
    }

    private static function image(string $name, string $label, string $directory): FileUpload
    {
        return FileUpload::make($name)->label($label)->disk('uploads')->directory($directory)->visibility('public')
            ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(5120)
            ->preventFilePathTampering()->required();
    }
}
