<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;

final class SiteSettings
{
    private const array GROUPS = [
        'general' => ['site_name', 'footer_description'],
        'contact' => ['address', 'working_hours', 'email', 'phones', 'map_url'],
        'social' => ['social_links'],
        'homepage' => ['homepage_publications', 'homepage_indicators', 'homepage_awareness'],
    ];

    public const array HOMEPAGE_INDICATOR_ICONS = [
        'mandates' => 'Mandates',
        'organization' => 'Organizational groups',
        'legislation' => 'Legislation categories',
        'sections' => 'Main sections',
    ];

    /** @param array<string, mixed> $values */
    private function __construct(public readonly array $values) {}

    public static function current(): self
    {
        $defaults = self::defaults();
        $stored = Setting::query()->whereIn('key', array_keys($defaults))->pluck('value', 'key')->all();

        return new self(array_replace($defaults, $stored));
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
            'site_name' => ['ar' => Lang::get('website.brand.name', [], 'ar'), 'en' => Lang::get('website.brand.name', [], 'en')],
            'footer_description' => ['ar' => Lang::get('website.footer.description', [], 'ar'), 'en' => Lang::get('website.footer.description', [], 'en')],
            'address' => ['ar' => Lang::get('website.contact.address_value', [], 'ar'), 'en' => Lang::get('website.contact.address_value', [], 'en')],
            'working_hours' => [],
            'email' => Config::string('contact.email'),
            'phones' => array_values(Config::array('contact.phones')),
            'map_url' => Config::string('contact.map_url'),
            'social_links' => array_map(
                fn (array $link): ?string => is_string($link['url'] ?? null) ? $link['url'] : null,
                Config::array('contact.social'),
            ),
            'homepage_publications' => [],
            'homepage_indicators' => [],
            'homepage_awareness' => [
                [
                    'title' => ['ar' => 'كيف تبحث عن تشريع؟', 'en' => 'How do you find legislation?'],
                    'description' => [
                        'ar' => 'ابدأ باسم التشريع أو رقم القرار، ثم استخدم نوع التشريع وسنة الإصدار لتضييق النتائج.',
                        'en' => 'Start with the title or decision number, then use the document type and year to narrow the results.',
                    ],
                    'target_url' => '/legislation/laws',
                ],
                [
                    'title' => ['ar' => 'لماذا الجريدة الرسمية؟', 'en' => 'Why consult the Official Gazette?'],
                    'description' => [
                        'ar' => 'تضم الجريدة الرسمية النصوص القانونية المنشورة. يمكنك تصفح أعدادها والبحث فيها بحسب السنة والشهر.',
                        'en' => 'The Official Gazette contains published legal texts. You can browse its issues and search by year and month.',
                    ],
                    'target_url' => '/gazette',
                ],
                [
                    'title' => ['ar' => 'مصادر قانونية موثوقة', 'en' => 'Reliable legal sources'],
                    'description' => [
                        'ar' => 'ارجع إلى الوثائق والأعداد الرسمية المنشورة، وتأكد من النص وتعديلاته عند الاستشهاد به.',
                        'en' => 'Refer to official documents and published issues, and check the text and its amendments before citing it.',
                    ],
                    'target_url' => '/legal-library',
                ],
            ],
        ];
    }
}
