<?php

namespace App\Mason\Ministry;

use App\Filament\Forms\Components\AppRichEditor;
use App\Mason\MinistrySection;
use App\Support\MediaContent;
use Filament\Actions\Action;
use Filament\Support\Enums\Width;

final class BiographySection extends MinistrySection
{
    protected const string LAYOUT = 'biography';

    protected const string LABEL = 'Biography';

    public static function configureBrickAction(Action $action): Action
    {
        return $action->modalWidth(Width::ThreeExtraLarge)->stickyModalFooter()->schema([
            self::legacyTitle(),
            AppRichEditor::make('body')->label(__('Text'))->translatable()->columnSpanFull(),
        ]);
    }

    public static function mergeSections(array $config): array
    {
        $body = [];
        foreach ((array) ($config['body'] ?? []) as $locale => $intro) {
            if (is_string($intro) && filled($intro)) {
                $body[$locale] = MediaContent::html($intro);
            }
        }

        foreach ($config['items'] as $item) {
            foreach (['title', 'body'] as $field) {
                foreach ((array) ($item[$field] ?? []) as $locale => $value) {
                    if (is_string($value) && filled($value)) {
                        $body[$locale] = ($body[$locale] ?? '').($field === 'title'
                            ? '<h3>'.e($value).'</h3>'
                            : MediaContent::html($value));
                    }
                }
            }
        }

        unset($config['items']);
        $config['body'] = $body;

        return $config;
    }
}
