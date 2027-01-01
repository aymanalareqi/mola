<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class SiteSettings
{
    public const string CHAT_URL_PATTERN = '~\Ahttps://(?:www\.)?tawk\.to/chat/[a-zA-Z0-9]+/[a-zA-Z0-9]+(?:\?[^\s#]*)?\z~';

    private const array GROUPS = [
        'seo' => ['seo_pages'],
        'general' => ['site_name', 'footer_description', 'header_logo', 'footer_logo'],
        'contact' => ['address', 'working_hours', 'email', 'phones', 'map_url'],
        'social' => ['social_links'],
        'chat' => ['chat_urls', 'services_intro'],
        'navigation' => ['header_menu', 'footer_menu'],
        'homepage' => ['homepage_publications', 'homepage_indicators'],
    ];

    /** @param array<string, mixed> $values */
    private function __construct(public readonly array $values) {}

    public static function current(): self
    {
        $defaults = self::defaults();
        $stored = Setting::query()->whereIn('key', array_keys($defaults))->pluck('value', 'key')->all();

        $values = array_replace($defaults, $stored);
        foreach ($values['header_menu'] as &$item) {
            foreach ($item['children'] ?? [] as $child) {
                if (in_array($child['route'] ?? null, ['services.directory', 'services.index'], true)) {
                    $item['route'] = 'services.index';
                    $item['kind'] = 'internal';
                    $item['children'] = [];
                    break;
                }
            }
        }
        unset($item);

        return new self($values);
    }

    /** @return array<string, mixed> */
    public function group(string $group): array
    {
        return Arr::only($this->values, self::GROUPS[$group]);
    }

    /** @param array<string, mixed> $values */
    public static function save(string $group, array $values): void
    {
        Setting::saveGroup($group, Arr::only($values, self::GROUPS[$group]));
    }

    public function localized(string $key): string
    {
        return self::translation($this->values[$key]);
    }

    public function chatUrl(): string
    {
        return self::translation($this->values['chat_urls']);
    }

    public function logoUrl(string $key): ?string
    {
        $path = $this->values[$key] ?? null;

        return is_string($path) && $path !== '' ? Storage::disk('uploads')->url($path) : null;
    }

    /** @param array<string, string|null> $translations */
    public static function translation(array $translations): string
    {
        $value = $translations[app()->getLocale()] ?? null;

        return filled($value) ? $value : ($translations['ar'] ?? '');
    }

    /** @return array<string, array{name: string, url: string}> */
    public function socialLinks(): array
    {
        $links = [];

        foreach (Config::array('contact.social') as $platform => $definition) {
            $url = $this->values['social_links'][$platform] ?? null;

            if (Str::isUrl($url, ['https'])) {
                $links[$platform] = ['name' => $definition['name'], 'url' => $url];
            }
        }

        return $links;
    }

    /** @return array<string, mixed> */
    private static function defaults(): array
    {
        return [
            'seo_pages' => [],
            'site_name' => ['ar' => Lang::get('website.brand.name', [], 'ar'), 'en' => Lang::get('website.brand.name', [], 'en')],
            'footer_description' => ['ar' => Lang::get('website.footer.description', [], 'ar'), 'en' => Lang::get('website.footer.description', [], 'en')],
            'chat_urls' => Config::array('services.tawk.chat_urls'),
            'services_intro' => ['ar' => Lang::get('website.services.intro', [], 'ar'), 'en' => Lang::get('website.services.intro', [], 'en')],
            'header_logo' => null,
            'footer_logo' => null,
            'address' => ['ar' => Lang::get('website.contact.address_value', [], 'ar'), 'en' => Lang::get('website.contact.address_value', [], 'en')],
            'working_hours' => [],
            'email' => Config::string('contact.email'),
            'phones' => array_values(Config::array('contact.phones')),
            'map_url' => Config::string('contact.map_url'),
            'social_links' => array_map(
                fn (array $link): ?string => is_string($link['url'] ?? null) ? $link['url'] : null,
                Config::array('contact.social'),
            ),
            ...SiteNavigation::defaults(),
            'homepage_publications' => [],
            'homepage_indicators' => [],
        ];
    }
}
