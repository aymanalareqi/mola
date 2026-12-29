<?php

namespace App\Mason\Ministry;

use App\Mason\MinistrySection;
use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Grid;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;

final class OrganizationSection extends MinistrySection
{
    protected const string LAYOUT = 'organization';

    protected const string LABEL = 'Organizational chart';

    private const int MAX_SECTORS = 40;

    public static function configureBrickAction(Action $action): Action
    {
        return $action->modalWidth(Width::ThreeExtraLarge)->stickyModalFooter()->schema([
            Grid::make(2)->schema([
                self::nameField('title', __('Chart title')),
                self::nameField('head', __('Top position')),
            ]),
            Repeater::make('leadership')->label(__('Offices reporting directly to the minister'))
                ->extraAttributes(['class' => 'organization-tree'])
                ->defaultItems(0)->collapsible()->truncateItemLabel(false)
                ->itemLabel(fn (array $state): string => (self::localized($state['name'] ?? null) ?: __('New office'))
                    .' · '.__('Sectors (:count)', ['count' => count($state['sectors'] ?? [])]))
                ->addActionLabel(__('Add office'))
                ->deleteAction(fn (Action $action) => $action->requiresConfirmation()
                    ->modalHeading(__('Delete this office and all its sectors and departments?')))
                ->schema([
                    self::nameField('name', __('Office name'), live: true),
                    self::sectors(),
                ]),
        ]);
    }

    private static function sectors(): Repeater
    {
        return Repeater::make('sectors')->label(__('Sectors in this office'))->defaultItems(0)->maxItems(self::MAX_SECTORS)
            ->addActionLabel(__('Add sector'))->collapsed()->truncateItemLabel(false)
            ->partiallyRenderAfterActionsCalled(false)
            ->itemLabel(fn (array $state): string => (self::localized($state['title'] ?? null) ?: __('New sector'))
                .' · '.__('Departments (:count)', ['count' => count($state['units'] ?? [])]))
            ->extraItemActions([self::moveSector()])
            ->deleteAction(fn (Action $action) => $action->requiresConfirmation()
                ->modalHeading(__('Delete this sector and its departments?')))
            ->schema([
                self::nameField('title', __('Sector name'), live: true),
                Repeater::make('units')->label(__('Departments in this sector'))->defaultItems(0)
                    ->addActionLabel(__('Add department'))->partiallyRenderAfterActionsCalled(false)
                    ->extraAttributes(['class' => 'organization-names'])
                    ->compact()->table([TableColumn::make(__('Department name'))->hiddenHeaderLabel()])
                    ->schema([self::nameField('name', __('Department name'), hiddenLabel: true)]),
            ]);
    }

    private static function moveSector(): Action
    {
        return Action::make('moveSector')->label(__('Move sector'))->icon(Heroicon::OutlinedArrowsRightLeft)
            ->tooltip(__('Move sector'))->modalHeading(__('Move sector and its departments'))
            ->visible(fn (Repeater $component): bool => self::destinations($component) !== [])
            ->schema(fn (Repeater $component): array => [
                Select::make('office')->label(__('Destination office'))->required()
                    ->options(self::destinations($component)),
            ])
            ->action(function (Repeater $component, array $arguments, array $data): void {
                $tree = $component->getParentRepeater();
                $offices = $tree->getRawState();
                $source = $component->getContainer()->getStatePath(false);
                $target = $data['office'];
                $key = $arguments['item'];

                if (! isset(self::destinations($component)[$target], $offices[$source]['sectors'][$key])) {
                    return;
                }

                $offices[$target]['sectors'][(string) str()->uuid()] = $offices[$source]['sectors'][$key];
                unset($offices[$source]['sectors'][$key]);
                $tree->rawState($offices);
                $tree->callAfterStateUpdated();
            });
    }

    /** @return array<string, string> */
    private static function destinations(Repeater $component): array
    {
        $source = $component->getContainer()->getStatePath(false);
        $options = [];
        foreach ($component->getParentRepeater()->getRawState() ?? [] as $key => $office) {
            $name = self::localized($office['name'] ?? null);
            if ((string) $key !== $source && filled($name) && count($office['sectors'] ?? []) < self::MAX_SECTORS) {
                $options[$key] = $name;
            }
        }

        return $options;
    }

    private static function nameField(string $key, string $label, bool $hiddenLabel = false, bool $live = false): Component
    {
        return TextInput::make($key)->label($label)->hiddenLabel($hiddenLabel)->placeholder($label)
            ->maxLength(255)->live(onBlur: true, condition: $live)
            ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar'));
    }

    /**
     * @param  array<string, mixed>  $config
     * @return array<string, mixed>
     */
    public static function normalizeConfig(array $config): array
    {
        if (array_key_exists('body', $config)) {
            $leaders = self::legacyRows($config['body']);
            $config['head'] = array_shift($leaders)['name'] ?? [];
            $config['leadership'] = $leaders;
            unset($config['body']);
        }

        // The old chart drew its only sector connector from the first office.
        $sectors = $config['items'] ?? [];
        unset($config['items']);
        foreach ($sectors as $sector) {
            if (! is_array($sector)) {
                continue;
            }

            if (array_key_exists('body', $sector)) {
                $sector['units'] = self::legacyRows($sector['body']);
                unset($sector['body']);
            }

            $config['leadership'][0]['sectors'][] = $sector;
        }

        return $config;
    }

    /** @return list<array{name: array<string, string>}> */
    private static function legacyRows(mixed $body): array
    {
        $rows = [];
        foreach (['ar', 'en'] as $locale) {
            $text = $body[$locale] ?? null;
            if (! is_string($text)) {
                continue;
            }

            $lines = preg_split('/\R/u', $text) ?: [];
            foreach (array_values(array_filter($lines, filled(...))) as $index => $line) {
                $rows[$index]['name'][$locale] = trim($line);
            }
        }

        return array_values($rows);
    }

    /** @return list<string> */
    public static function localizedNames(mixed $rows): array
    {
        $names = [];
        foreach (is_array($rows) ? $rows : [] as $row) {
            $name = self::localized($row['name'] ?? null);
            if (filled($name)) {
                $names[] = $name;
            }
        }

        return $names;
    }
}
