<?php

namespace App\Mason\Ministry;

use App\Mason\MinistrySection;
use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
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
            self::nameField('head', __('Top position')),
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
                self::departments(),
            ]);
    }

    private static function departments(bool $nested = false): Repeater
    {
        return Repeater::make($nested ? 'children' : 'units')
            ->label($nested ? __('Subunits') : __('Departments in this sector'))
            ->addActionLabel($nested ? __('Add subunit') : __('Add department'))
            ->defaultItems(0)->collapsed()->compact()->truncateItemLabel(false)
            ->itemLabel(fn (array $state) => self::localized($state['name'] ?? null) ?: __('Department name'))
            ->partiallyRenderAfterActionsCalled(false)
            ->extraItemActions($nested ? [] : [self::moveDepartment()])
            ->deleteAction(fn (Action $action) => $action->requiresConfirmation())
            ->schema(fn (): array => [
                self::nameField('name', __('Department name'), live: true),
                self::departments(true),
            ]);
    }

    /** @return array<string, string> */
    private static function sectorOptions(Repeater $component): array
    {
        $current = $component->getContainer()->getStatePath(false);
        $tree = $component->getParentRepeater()->getParentRepeater();
        $options = [];
        foreach ($tree->getRawState() ?? [] as $officeId => $office) {
            foreach ($office['sectors'] ?? [] as $sectorId => $sector) {
                $name = self::localized($sector['title'] ?? null);
                if ((string) $sectorId !== $current && filled($name)) {
                    $options[$officeId.':'.$sectorId] = self::localized($office['name'] ?? null).' / '.$name;
                }
            }
        }

        return $options;
    }

    private static function moveDepartment(): Action
    {
        return Action::make('moveDepartment')->label(__('Move department'))->icon(Heroicon::OutlinedArrowsRightLeft)
            ->tooltip(__('Move department'))->visible(fn (Repeater $component) => self::sectorOptions($component) !== [])
            ->schema(fn (Repeater $component) => [
                Select::make('sector')->label(__('Destination sector'))->required()->searchable()
                    ->options(self::sectorOptions($component)),
            ])
            ->action(function (Repeater $component, array $arguments, array $data): void {
                $sectors = $component->getParentRepeater();
                $tree = $sectors->getParentRepeater();
                $offices = $tree->getRawState();
                $office = $sectors->getContainer()->getStatePath(false);
                $sector = $component->getContainer()->getStatePath(false);
                $item = $arguments['item'];
                if (! isset(self::sectorOptions($component)[$data['sector']], $offices[$office]['sectors'][$sector]['units'][$item])) {
                    return;
                }

                [$targetOffice, $targetSector] = explode(':', $data['sector'], 2);
                $offices[$targetOffice]['sectors'][$targetSector]['units'][(string) str()->uuid()] = $offices[$office]['sectors'][$sector]['units'][$item];
                unset($offices[$office]['sectors'][$sector]['units'][$item]);
                $tree->rawState($offices);
                $tree->callAfterStateUpdated();
            });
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

    private static function nameField(string $key, string $label, bool $live = false): Component
    {
        return TextInput::make($key)->label($label)->placeholder($label)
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
}
