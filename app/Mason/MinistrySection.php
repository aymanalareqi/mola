<?php

namespace App\Mason;

use App\Enums\MinistryValueIcon;
use App\Filament\Forms\Components\SvgUpload;
use App\Models\ContentPage;
use Awcodes\Mason\Brick;
use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;

abstract class MinistrySection extends Brick
{
    protected const string LAYOUT = '';

    protected const string LABEL = '';

    private const string LEGACY_ID = 'ministry-section';

    public static function getId(): string
    {
        return 'ministry-'.static::LAYOUT;
    }

    public static function getLabel(): string
    {
        return __(static::LABEL);
    }

    /** @param array<string, mixed> $config */
    public static function getOutlineLabel(array $config): ?string
    {
        return self::localized($config['title'] ?? null) ?: null;
    }

    /** @return array<string, class-string<self>> */
    public static function bricks(): array
    {
        return [
            'text' => Ministry\TextSection::class,
            'vision' => Ministry\VisionSection::class,
            'mission' => Ministry\MissionSection::class,
            'values' => Ministry\ValuesSection::class,
            'video' => Ministry\VideoSection::class,
            'portrait' => Ministry\PortraitSection::class,
            'numbered' => Ministry\NumberedListSection::class,
            'biography' => Ministry\BiographySection::class,
            'organization' => Ministry\OrganizationSection::class,
            'departments' => Ministry\DepartmentsSection::class,
            'gallery' => Ministry\GallerySection::class,
            'empty' => Ministry\EmptyStateSection::class,
        ];
    }

    /** @param array<string, mixed> $block
     * @return array<string, mixed>
     */
    public static function normalizeBlock(array $block): array
    {
        if (($block['type'] ?? null) !== 'masonBrick') {
            return $block;
        }

        if (($block['attrs']['id'] ?? null) === self::LEGACY_ID) {
            $layout = $block['attrs']['config']['layout'] ?? 'text';
            $brick = is_string($layout) ? self::bricks()[$layout] ?? null : null;

            if ($brick !== null) {
                $block['attrs']['id'] = $brick::getId();
                unset($block['attrs']['config']['layout'], $block['attrs']['label'], $block['attrs']['preview']);
            }
        }

        if (($block['attrs']['id'] ?? null) === Ministry\ValuesSection::getId()) {
            foreach ($block['attrs']['config']['items'] ?? [] as $key => $item) {
                if (! is_array($item) || ! array_key_exists('icon', $item)) {
                    continue;
                }

                $legacyIcon = is_string($item['icon']) ? MinistryValueIcon::tryFrom($item['icon']) : null;
                $block['attrs']['config']['items'][$key]['icon_path'] = $item['icon_path'] ?? $legacyIcon?->path();
                unset($block['attrs']['config']['items'][$key]['icon']);
            }
        }

        if (($block['attrs']['id'] ?? null) === Ministry\VideoSection::getId()
            && ! isset($block['attrs']['config']['video_source'])
            && filled($block['attrs']['config']['video'] ?? null)) {
            $block['attrs']['config']['video_source'] = 'upload';
        }

        return $block;
    }

    public static function configureBrickAction(Action $action): Action
    {
        return $action->schema([
            static::titleField(),
            Textarea::make('body')->label(__('Text'))->rows(5)->maxLength(20000)->translatable()
                ->visible(in_array(static::LAYOUT, ['text', 'vision', 'mission', 'portrait', 'numbered', 'biography', 'organization'], true)),
            static::imageField()->visible(in_array(static::LAYOUT, ['vision', 'mission', 'portrait'], true)),
            FileUpload::make('photos')->label(__('Photos'))->directory('content-pages/gallery')
                ->visibility('public')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(5120)->multiple()->maxFiles(12)->reorderable()
                ->preventFilePathTampering(allowFilePathUsing: static::isSavedMediaPath(...))
                ->visible(static::LAYOUT === 'gallery'),
            Repeater::make('items')->label(__('Items'))->schema([
                TextInput::make('title')->label(__('Title'))->maxLength(255)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                Textarea::make('body')->label(__('Text'))->maxLength(20000)->translatable(),
                SvgUpload::make('icon_path')->label(__('Icon'))
                    ->directory(MinistryValueIcon::DIRECTORY)
                    ->preventFilePathTampering(allowFilePathUsing: static::isSavedMediaPath(...))
                    ->visible(static::LAYOUT === 'values'),
            ])->defaultItems(0)->maxItems(40)->visible(in_array(static::LAYOUT, ['values', 'organization', 'departments', 'biography'], true)),
        ]);
    }

    protected static function titleField(): Component
    {
        return TextInput::make('title')->label(__('Title'))->maxLength(255)
            ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar'));
    }

    protected static function imageField(): FileUpload
    {
        return FileUpload::make('image')->label(__('Image'))->directory('content-pages')
            ->visibility('public')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(5120)->preventFilePathTampering(allowFilePathUsing: static::isSavedMediaPath(...));
    }

    protected static function isSavedMediaPath(string $file, FileUpload $component, ?ContentPage $record): bool
    {
        foreach ($record?->masonContent() ?? [] as $block) {
            $attributes = $block['attrs'] ?? [];

            if (($attributes['id'] ?? null) !== static::getId()) {
                continue;
            }

            $paths = $component->getName() === 'icon_path'
                ? data_get($attributes, 'config.items.*.icon_path', [])
                : (array) ($attributes['config'][$component->getName()] ?? []);

            if (in_array($file, $paths, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<string, mixed>  $config
     * @param  array<string, mixed>|null  $data
     */
    public static function toHtml(array $config, ?array $data = null): string
    {
        return view('mason.ministry-section', [
            'layout' => static::LAYOUT,
            'settings' => $config,
            'inArticle' => ($data['articleLayout'] ?? null) === static::LAYOUT,
            'publicPage' => $data['publicPage'] ?? false,
        ])->render();
    }

    public static function localized(mixed $content): string
    {
        if (! is_array($content)) {
            return '';
        }

        $value = $content[app()->getLocale()] ?? null;
        $value = filled($value) ? $value : ($content['ar'] ?? '');

        return is_string($value) ? $value : '';
    }

    /** @param array<string, mixed> $settings
     * @return array<string, mixed>
     */
    public static function block(array $settings): array
    {
        return self::normalizeBlock(['type' => 'masonBrick', 'attrs' => ['id' => self::LEGACY_ID, 'config' => $settings]]);
    }
}
