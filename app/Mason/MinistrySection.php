<?php

namespace App\Mason;

use App\Enums\MinistryValueIcon;
use App\Filament\Forms\Components\AppRichEditor;
use App\Filament\Forms\Components\SvgUpload;
use App\Models\ContentPage;
use App\Support\MediaContent;
use Awcodes\Mason\Brick;
use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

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

        if (($block['attrs']['id'] ?? null) === Ministry\OrganizationSection::getId()) {
            $block['attrs']['config'] = Ministry\OrganizationSection::normalizeConfig($block['attrs']['config'] ?? []);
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

        $id = $block['attrs']['id'] ?? null;
        $body = $block['attrs']['config']['body'] ?? null;
        if (is_array($body) && is_string($id) && self::hasRichBody($id)) {
            foreach ($body as $locale => $value) {
                if (is_string($value) && ! MediaContent::isRichText($value)) {
                    $block['attrs']['config']['body'][$locale] = $id === Ministry\NumberedListSection::getId()
                        ? Ministry\NumberedListSection::fromLines($value)
                        : self::legacyParagraphs($value, $id === Ministry\BiographySection::getId());
                }
            }
        }

        if ($id === Ministry\BiographySection::getId() && is_array($block['attrs']['config']['items'] ?? null)) {
            $block['attrs']['config'] = Ministry\BiographySection::mergeSections($block['attrs']['config']);
            unset($block['attrs']['preview']);
        }

        return $block;
    }

    private static function hasRichBody(string $id): bool
    {
        return in_array($id, [
            Ministry\TextSection::getId(),
            Ministry\PortraitSection::getId(),
            Ministry\NumberedListSection::getId(),
            Ministry\BiographySection::getId(),
        ], true);
    }

    // Keep the old paragraph breaks and bold introduction when opening a block in the editor.
    private static function legacyParagraphs(string $value, bool $biography): string
    {
        $paragraphs = preg_split('/(?:\R[ \t]*){2,}/u', $value, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if (count($paragraphs) < 2) {
            return $value;
        }

        $html = '';
        foreach ($paragraphs as $index => $paragraph) {
            $text = str_replace(["\r\n", "\r", "\n"], '<br>', e($paragraph));
            $html .= $biography && $index === 0 ? "<p><strong>{$text}</strong></p>" : "<p>{$text}</p>";
        }

        return $html;
    }

    public static function configureBrickAction(Action $action): Action
    {
        $body = self::hasRichBody(static::getId())
            ? AppRichEditor::make('body')
            : Textarea::make('body')->rows(5);
        if (static::LAYOUT === 'numbered') {
            $body->toolbarButtons([['orderedList', 'bulletList'], ['bold', 'italic'], ['undo', 'redo']]);
        }

        return $action->schema([
            in_array(static::LAYOUT, ['vision', 'mission'], true)
                ? TextInput::make('title')->label(__('Title'))->maxLength(255)->translatable()->columnSpanFull()
                : static::legacyTitle(),
            $body->label(__('Text'))->maxLength(20000)->translatable()->columnSpanFull()
                ->visible(in_array(static::LAYOUT, ['text', 'vision', 'mission', 'portrait', 'numbered'], true)),
            static::imageField()->visible(in_array(static::LAYOUT, ['vision', 'mission', 'portrait'], true)),
            FileUpload::make('photos')->label(__('Photos'))->directory('content-pages/gallery')
                ->visibility('public')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(5120)->multiple()->maxFiles(12)->reorderable()
                ->preventFilePathTampering(allowFilePathUsing: static::isSavedMediaPath(...))
                ->visible(static::LAYOUT === 'gallery'),
            Repeater::make('items')->label(__('Items'))->schema([
                TextInput::make('title')->label(__('Title'))->maxLength(255)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                Textarea::make('body')->label(__('Text'))->maxLength(20000)->translatable()->columnSpanFull(),
                SvgUpload::make('icon_path')->label(__('Icon'))
                    ->directory(MinistryValueIcon::DIRECTORY)
                    ->preventFilePathTampering(allowFilePathUsing: static::isSavedMediaPath(...))
                    ->visible(static::LAYOUT === 'values'),
            ])->defaultItems(0)->maxItems(40)->visible(in_array(static::LAYOUT, ['values', 'departments'], true)),
        ]);
    }

    // Keep existing section captions when editing older pages.
    protected static function legacyTitle(): Hidden
    {
        return Hidden::make('title')->dehydrated(fn ($state): bool => filled($state));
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
