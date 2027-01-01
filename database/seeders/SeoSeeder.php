<?php

namespace Database\Seeders;

use App\Models\AwarenessMessage;
use App\Models\ContentPage;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\GalleryVideo;
use App\Models\GazetteIssue;
use App\Models\LegalDocument;
use App\Models\MediaPost;
use App\Models\PressRelease;
use App\Models\Setting;
use App\Support\MediaContent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class SeoSeeder extends Seeder
{
    private const IMAGE = 'seo/ministry.webp';

    private const MINISTRY = [
        'ministry-overview' => ['تعرّف على وزارة الشؤون القانونية في اليمن ورؤيتها ورسالتها والقيم التي توجه عملها.', 'Learn about the Ministry of Legal Affairs of Yemen, its vision, mission and values.'],
        'minister-message' => ['اقرأ كلمة وزير الشؤون القانونية حول دور الوزارة وأولويات عملها في خدمة المجتمع.', 'Read the message of the Minister of Legal Affairs about the ministry’s role and priorities.'],
        'minister-biography' => ['اطلع على السيرة الذاتية لوزير الشؤون القانونية والمؤهلات العلمية والخبرات المهنية.', 'Explore the biography, qualifications and professional experience of the Minister of Legal Affairs.'],
        'ministry-mandates' => ['تعرّف على مهام الوزارة في إعداد التشريعات ومراجعتها وتقديم المشورة القانونية وتمثيل الدولة.', 'Explore the ministry’s responsibilities for drafting and reviewing legislation, providing legal advice and representing the state.'],
        'ministry-organization' => ['استكشف الهيكل التنظيمي للوزارة وابحث عن المكاتب والقطاعات والإدارات والوحدات التابعة لها.', 'Explore the ministry’s organizational chart and find offices, sectors, departments and their reporting lines.'],
        'ministry-departments' => ['تصفح قطاعات وزارة الشؤون القانونية وتعرّف على الإدارات التابعة لكل قطاع.', 'Browse the sectors of the Ministry of Legal Affairs and the departments in each sector.'],
    ];

    public function run(): void
    {
        $pages = require __DIR__.'/assets/seo.php';
        $this->seedSettings($pages);

        // Media subtypes share a table but use separate morph types in Filament.
        foreach ([
            ContentPage::class => 'default',
            LegalDocument::class => 'legislation.index',
            GazetteIssue::class => 'gazette.index',
            MediaPost::class => 'news.index',
            Event::class => 'events.index',
            PressRelease::class => 'press-releases.index',
            AwarenessMessage::class => 'awareness.show',
            GalleryAlbum::class => 'photos.index',
            GalleryVideo::class => 'videos.index',
        ] as $model => $route) {
            $query = $model::query()->with('seo');
            if ($model === MediaPost::class) {
                $query->news();
            }

            foreach ($query->lazyById(100) as $record) {
                $section = $record instanceof LegalDocument && $record->catalog
                    ? 'legislation.'.$record->catalog->value.'.index' : $route;
                $seo = $record->seo ?? $record->seo()->make();
                foreach (['ar', 'en'] as $locale) {
                    $category = match ($section) {
                        'legislation.index' => $locale === 'ar' ? 'الدستور اليمني' : 'Constitution of Yemen',
                        'awareness.show' => $locale === 'ar' ? 'التوعية القانونية' : 'Legal awareness',
                        default => $pages[$section][$locale][0],
                    };
                    $title = $record->getTranslation('title', $locale, false) ?: $record->getTranslation('title', 'ar', false);
                    $name = Str::squish($title ?: $category);
                    $title = mb_strlen($name) <= 60 ? $name : Str::limit($name, 59, '…', preserveWords: true);
                    $fields = [
                        'title' => $title,
                        'description' => $this->description($record, $locale) ?: Str::limit($name.' — '.$category, 159, '…', preserveWords: true),
                        'keywords' => implode(',', array_unique([$name, $category, $locale === 'ar' ? 'اليمن' : 'Yemen'])),
                    ];
                    foreach ($fields as $field => $value) {
                        if (blank($seo->getTranslation($field, $locale, false))) {
                            $seo->setTranslation($field, $locale, $value);
                        }
                    }
                }
                if ($seo->isDirty()) {
                    $seo->save();
                }
            }
        }
    }

    private function description(Model $record, string $locale): string
    {
        if ($record instanceof ContentPage && isset(self::MINISTRY[$record->slug])) {
            return self::MINISTRY[$record->slug][$locale === 'ar' ? 0 : 1];
        }
        foreach (['summary', 'description', 'body', 'subject', 'decision_text'] as $field) {
            if ($record->isTranslatableAttribute($field)) {
                $text = MediaContent::text($record->getTranslation($field, $locale, false) ?? '');
                if (filled($text) && ! preg_match('/تجريبي|للمعاينة|\bsample\b|\bdemo\b/iu', $text)) {
                    return Str::limit(Str::squish($text), 159, '…', preserveWords: true);
                }
            }
        }

        return '';
    }

    private function seedSettings(array $pages): void
    {
        $setting = Setting::firstOrNew(['key' => 'seo_pages'], ['group' => 'seo']);
        $rows = collect($setting->value ?? [])->keyBy('route')->all();
        foreach ($pages as $route => $translations) {
            $rows[$route] ??= ['route' => $route];
            foreach ($translations as $locale => $values) {
                foreach (['title', 'description', 'keywords'] as $index => $field) {
                    if (blank($rows[$route][$field][$locale] ?? null)) {
                        $rows[$route][$field][$locale] = $values[$index];
                    }
                }
            }
        }
        if (blank($rows['default']['og_image'] ?? null)) {
            $disk = Storage::disk('uploads');
            if (! $disk->exists(self::IMAGE) && ! $disk->putFileAs('seo', new File(__DIR__.'/assets/home-slide-ministry.webp'), 'ministry.webp', 'public')) {
                throw new RuntimeException('Could not store the default SEO image.');
            }
            $rows['default']['og_image'] = self::IMAGE;
        }

        $setting->value = array_values($rows);
        if ($setting->isDirty()) {
            $setting->save();
        }
    }
}
