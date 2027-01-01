<?php

namespace App\Support;

use App\Models\ContentPage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;

/**
 * @phpstan-type DefaultLink array{label: array{ar: mixed, en: mixed}, route: string|null, kind: string, enabled: bool}
 * @phpstan-type DefaultGroup array{label: array{ar: mixed, en: mixed}, route: string|null, kind: string, enabled: bool, children: list<DefaultLink>}
 * @phpstan-type ResolvedLink array{label: string, route: string|null, url: string|null, new_tab: bool, children: list<array<string, mixed>>}
 */
final class SiteNavigation
{
    /** @var Collection<string, ContentPage> */
    public readonly Collection $ministryPages;

    public function __construct()
    {
        $this->ministryPages = ContentPage::query()->where('published', true)
            ->orderBy('sort_order')->orderBy('id')->get(['id', 'slug', 'title', 'icon_path'])
            ->keyBy(fn (ContentPage $page): string => $page->navigationKey());
    }

    /** @return array{header_menu: list<DefaultGroup>, footer_menu: list<DefaultGroup>} */
    public static function defaults(): array
    {
        $sections = [
            'website.navigation.home' => ['route' => 'home'],
            'website.navigation.ministry' => ['route' => null, 'kind' => 'ministry'],
            'website.navigation.legislation' => [
                'route' => 'legislation.laws.index',
                'children' => [
                    'legislation.index' => 'website.legislation.constitution',
                    'legislation.laws.index' => 'website.legislation.laws',
                    'legislation.regulations.index' => 'website.legislation.regulations',
                    'legislation.agreements.index' => 'website.legislation.agreements',
                    'legislation.treaties.index' => 'website.legislation.treaties',
                    'legislation.decisions.index' => 'website.legislation.decisions',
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
            'website.navigation.electronic_services' => ['route' => 'services.index'],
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
            $item['kind'] = $section['kind'] ?? 'internal';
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
        $routes = self::defaultDestinations();
        foreach (ContentPage::query()->orderBy('sort_order')->orderBy('id')->get(['id', 'slug', 'title']) as $page) {
            $routes[$page->navigationKey()] = $page->title;
        }

        return $routes;
    }

    /** @return array<string, string> */
    private static function defaultDestinations(): array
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

    /** @return list<ResolvedLink> */
    private function ministryLinks(): array
    {
        $links = [];
        foreach ($this->ministryPages as $route => $page) {
            $links[] = [
                'label' => $page->title,
                'route' => $route,
                'url' => $page->publicUrl(),
                'new_tab' => false,
                'children' => [],
            ];
        }

        return $links;
    }

    /**
     * @param  array<array-key, mixed>  $rows
     * @return list<ResolvedLink>
     */
    public function items(array $rows, bool $groups = false): array
    {
        return $this->resolve($rows, self::defaultDestinations(), $groups);
    }

    /**
     * @param  array<array-key, mixed>  $rows
     * @param  array<string, string>  $routes
     * @return list<ResolvedLink>
     */
    private function resolve(array $rows, array $routes, bool $groups = false): array
    {
        $items = [];
        foreach ($rows as $row) {
            if (! ($row['enabled'] ?? true)) {
                continue;
            }

            $kind = $row['kind'] ?? 'internal';
            $route = null;
            $url = null;
            $children = [];

            if ($groups || $kind === 'ministry' || $kind === 'dropdown' || ! empty($row['children'])) {
                $children = $kind === 'ministry'
                    ? $this->ministryLinks()
                    : $this->resolve($row['children'] ?? [], $routes);

                if ($children === []) {
                    continue;
                }
            } elseif ($kind === 'external') {
                $url = $row['url'] ?? null;
                if (! Str::isUrl($url, ['http', 'https'])) {
                    continue;
                }
            } else {
                $route = $row['route'] ?? '';
                $url = str_starts_with($route, 'ministry.')
                    ? $this->ministryPages->get($route)?->publicUrl()
                    : (isset($routes[$route]) ? PublicUrl::route($route) : null);
                if ($url === null) {
                    continue;
                }
            }

            $items[] = [
                'label' => SiteSettings::translation($row['label']),
                'route' => $route,
                'url' => $url,
                'new_tab' => $kind === 'external' && ($row['new_tab'] ?? false),
                'children' => $children,
            ];
        }

        return $items;
    }
}
