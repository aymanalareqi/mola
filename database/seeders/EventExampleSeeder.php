<?php

namespace Database\Seeders;

use App\Enums\MediaPostStatus;
use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class EventExampleSeeder extends Seeder
{
    public function run(): void
    {
        $examples = [
            'events-al-bayda-office' => ['ministry-event.webp', [
                'ar' => 'فعالية وزارة الشؤون القانونية تنعي مدير مكتبها بالبيضاء',
                'en' => 'Ministry of Legal Affairs event commemorates its Al Bayda office director',
            ]],
            'events-legislative-cooperation' => ['cooperation.webp', [
                'ar' => 'وزارة الشؤون القانونية تبحث مع السفيرة الهولندية تعزيز التعاون المشترك في المجالات القانونية والتشريعية',
                'en' => 'Ministry of Legal Affairs discusses legal and legislative cooperation with the Dutch ambassador',
            ]],
            'events-legal-drafting-training' => ['training.webp', [
                'ar' => 'وزارة الشؤون القانونية تنظم برنامجًا تدريبيًا لتطوير مهارات كوادرها في صياغة الفتوى والرأي القانوني',
                'en' => 'Ministry of Legal Affairs holds training on drafting legal opinions',
            ]],
            'events-cybercrime-legislation' => ['agreement.webp', [
                'ar' => 'وزارة الشؤون القانونية ومنظمة سيفرورلد توقعان مذكرة تفاهم لتطوير تشريعات جرائم تقنية المعلومات',
                'en' => 'Ministry of Legal Affairs and Saferworld sign a memorandum on cybercrime legislation',
            ]],
        ];

        foreach (array_reverse($examples, preserve_keys: true) as $slug => [$filename, $title]) {
            if (Event::where('slug', $slug)->exists()) {
                continue;
            }

            $path = Storage::putFileAs('events', new File(__DIR__.'/assets/events/'.$filename), $filename, 'public');

            if ($path === false) {
                throw new RuntimeException("Could not store the example event cover [{$filename}].");
            }

            Event::create([
                'slug' => $slug,
                'title' => $title,
                'body' => [
                    'ar' => 'هذه مادة تجريبية لمعاينة صفحة تفاصيل الفعالية في المركز الإعلامي.',
                    'en' => 'This sample entry previews how event details appear in the media center.',
                ],
                'cover_path' => $path,
                'event_on' => '2026-11-26',
                'published_at' => '2026-11-26 10:00:00',
                'status' => MediaPostStatus::Published,
            ]);
        }
    }
}
