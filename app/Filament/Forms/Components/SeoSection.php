<?php

namespace App\Filament\Forms\Components;

use App\Models\Setting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Arr;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

final class SeoSection
{
    public static function make(): Section
    {
        return Section::make(__('SEO settings'))->collapsed()->columnSpanFull()
            ->relationship('seo', condition: static function (?array $state): bool {
                $fields = Arr::only($state ?? [], ['title', 'description', 'keywords', 'og_image']);

                return collect(Arr::flatten($fields))->contains(fn ($value) => filled($value));
            })
            ->schema(self::fields());
    }

    public static function fields(bool $settings = false): array
    {
        return [
            TextInput::make('title')->label(__('Meta title'))->maxLength(60)
                ->helperText(__('Leave blank to use the page title.'))->translatable(),
            Textarea::make('description')->label(__('Meta description'))->rows(3)->maxLength(500)->translatable(),
            TagsInput::make('keywords')->label(__('Meta keywords'))->separator(',')->splitKeys([',', '،'])->dehydrateStateUsing(fn ($state) => implode(',', $state ?? []))->translatable(),
            FileUpload::make('og_image')->label(__('Social sharing image'))->disk('uploads')->directory('seo')
                ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->visibility('public')
                ->maxSize(2048)->imagePreviewHeight('150')->helperText(__('Recommended size 1200 × 630 pixels.'))
                // Filament validates relationship fields again after storing the upload.
                ->saveUploadedFileUsing(static function (FileUpload $component, TemporaryUploadedFile $file): ?string {
                    $path = $component->saveUploadedFile($file);
                    request()->attributes->set('seo-upload.'.$component->getStatePath(), $path);

                    return $path;
                })
                ->preventFilePathTampering(allowFilePathUsing: static fn (FileUpload $component, string $file): bool => request()->attributes->get('seo-upload.'.$component->getStatePath()) === $file
                    || ($settings && in_array($file, array_column(Setting::where('key', 'seo_pages')->first()?->value ?? [], 'og_image'), true))),
        ];
    }
}
