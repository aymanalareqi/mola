<?php

namespace App\Support;

use App\Enums\MinistryPage;
use App\Models\ElectronicService;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;

/**
 * @phpstan-type DefaultLink array{label: array{ar: mixed, en: mixed}, route: string|null, kind: string, enabled: bool}
 * @phpstan-type DefaultGroup array{label: array{ar: mixed, en: mixed}, route: string|null, kind: string, enabled: bool, children: list<DefaultLink>}
 * @phpstan-type ResolvedLink array{label: string, route: string|null, url: string|null, new_tab: bool, children: list<array<string, mixed>>}
 */
final class SiteNavigation
{
    /** @return array{header_menu: list<DefaultGroup>, footer_menu: list<DefaultGroup>} */
    public static function defaults(): array
    {
        $sections = [
            'website.navigation.home' => ['route' => 'home'],
            'website.navigation.ministry' => [
                'route' => 'ministry.index',
                'children' => collect(MinistryPage::cases())->mapWithKeys(fn (MinistryPage $page) => [
                    'ministry.'.$page->routeSuffix() => $page->navigationLabel(),
                ])->all(),
            ],
            'website.navigation.legislation' => [
                'route' => 'legislation.laws.index',
                'children' => [
                    'legislation.index' => 'website.legislation.constitution',
                    'legislation.laws.index' => 'website.legislation.laws',
                    'legislation.regulations.index' => 'website.legislation.regulations',
                    'legislation.agreements.index' => 'website.legislation.agreements',
                    'legislation.treaties.index' => 'website.legislation.treaties',
                ],
            ],
            'website.navigation.publications' => [
                'route' => 'publications.index',
                'children' => [
                    'publications.index' => 'website.publications.research',
                    'publications.guides' => 'website.publications.guides',
                    'publications.archive' => 'website.publications.archive',
                ],
            ],
            'website.navigation.official_gazette' => [
                'route' => 'gazette.about',
                'children' => [
                    'gazette.about' => 'website.gazette.about',
                    'gazette.index' => 'website.gazette.archive',
                ],
            ],
            'website.navigation.legal_library' => ['route' => 'legal-library.index'],
            'website.navigation.media_center' => [
                'route' => 'news.index',
                'children' => [
                    'news.index' => 'website.news.title',
                    'events.index' => 'website.events.title',
                    'press-releases.index' => 'website.navigation.press_releases',
                    'photos.index' => 'website.photos.title',
                    'videos.index' => 'website.videos.title',
                ],
            ],
            'website.navigation.electronic_services' => [
                'route' => 'services.index',
                'children' => [
                    'services.directory' => 'website.services.directory',
                    'services.consultation' => 'website.services.consultation',
                    'services.request-follow-up' => 'website.service_requests.follow_up',
                ],
            ],
            'website.home.contact' => ['route' => 'contact.index'],
        ];
        $links = [
            'website.navigation.ministry_overview' => 'ministry.index',
            'website.navigation.legislation' => 'legislation.laws.index',
            'website.navigation.minister_message' => 'ministry.message',
            'website.navigation.sectors_departments' => 'ministry.departments',
            'website.navigation.organizational_structure' => 'ministry.organization',
            'website.navigation.legal_library' => 'legal-library.index',
            'website.navigation.media_center' => 'news.index',
            'website.navigation.press_releases' => 'press-releases.index',
            'website.navigation.official_gazette' => 'gazette.index',
            'website.navigation.publications' => 'publications.index',
            'website.navigation.contact_information' => 'contact.index',
            'website.navigation.electronic_services' => 'services.index',
        ];
        $groups = [
            'website.navigation.about_ministry' => ['website.navigation.ministry_overview', 'website.navigation.minister_message', 'website.navigation.sectors_departments', 'website.navigation.organizational_structure'],
            'website.navigation.legal_content' => ['website.navigation.legislation', 'website.navigation.official_gazette', 'website.navigation.legal_library', 'website.navigation.publications'],
            'website.navigation.contact_support' => ['website.navigation.contact_information', 'website.navigation.media_center', 'website.navigation.electronic_services', 'website.navigation.press_releases'],
        ];

        $header = [];
        foreach ($sections as $label => $section) {
            $item = self::defaultItem($label, $section['route']);
            $item['children'] = self::defaultLinks($section['children'] ?? []);
            if ($item['children'] !== []) {
                $item['kind'] = 'dropdown';
                $item['route'] = null;
            }
            $header[] = $item;
        }

        $footer = [];
        foreach ($groups as $label => $items) {
            $group = self::defaultItem($label);
            // Retain the order in the footer group definition.
            $group['children'] = array_map(fn (string $key) => self::defaultItem($key, $links[$key]), $items);
            $footer[] = $group;
        }

        return ['header_menu' => $header, 'footer_menu' => $footer];
    }

    /**
     * @param  array<string, string>  $links
     * @return list<DefaultLink>
     */
    private static function defaultLinks(array $links): array
    {
        $items = [];
        foreach ($links as $route => $label) {
            $items[] = self::defaultItem($label, $route);
        }

        return $items;
    }

    /** @return DefaultLink */
    private static function defaultItem(string $label, ?string $route = null): array
    {
        return [
            'label' => ['ar' => Lang::get($label, [], 'ar'), 'en' => Lang::get($label, [], 'en')],
            'route' => $route,
            'kind' => 'internal',
            'enabled' => true,
        ];
    }

    /** @return array<string, string> */
    public static function destinations(): array
    {
        $routes = [];
        foreach (self::defaults() as $groups) {
            foreach ($groups as $group) {
                foreach ([$group, ...$group['children']] as $item) {
                    if ($item['route'] !== null) {
                        $routes[$item['route']] ??= SiteSettings::translation($item['label']);
                    }
                }
            }
        }

        return $routes;
    }

    /**
     * @param  array<array-key, mixed>  $rows
     * @return list<ResolvedLink>
     */
    public static function items(array $rows, bool $groups = false): array
    {
        $routes = self::destinations();
        $consultationAvailable = ElectronicService::publishedConsultation() !== null;

        return self::resolve($rows, $routes, $consultationAvailable, $groups);
    }

    /**
     * @param  array<array-key, mixed>  $rows
     * @param  array<string, string>  $routes
     * @return list<ResolvedLink>
     */
    private static function resolve(array $rows, array $routes, bool $consultationAvailable, bool $groups = false): array
    {
        $items = [];
        foreach ($rows as $row) {
            if (! ($row['enabled'] ?? true)) {
                continue;
            }

            $route = $row['route'] ?? null;
            $external = ($row['kind'] ?? 'internal') === 'external';
            $url = $row['url'] ?? null;
            $dropdown = ($row['kind'] ?? null) === 'dropdown' || ! empty($row['children']);
            $children = self::resolve($row['children'] ?? [], $routes, $consultationAvailable);

            if (($groups || $dropdown) ? $children === [] : ($external
                ? ! Str::isUrl($url, ['http', 'https'])
                : (! isset($routes[$route]) || ($route === 'services.consultation' && ! $consultationAvailable)))) {
                continue;
            }

            $items[] = [
                'label' => SiteSettings::translation($row['label']),
                'route' => $external || $groups || $dropdown ? null : $route,
                'url' => $groups || $dropdown ? null : ($external ? $url : PublicUrl::route($route)),
                'new_tab' => $external && ($row['new_tab'] ?? false),
                'children' => $children,
            ];
        }

        return $items;
    }
}
