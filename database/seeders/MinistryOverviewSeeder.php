<?php

namespace Database\Seeders;

use App\Enums\MinistryValueIcon;
use App\Mason\MinistrySection;
use App\Models\ContentPage;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class MinistryOverviewSeeder extends Seeder
{
    public function run(): void
    {
        foreach (MinistryValueIcon::cases() as $icon) {
            if (! Storage::exists($icon->path()) && Storage::putFileAs(
                MinistryValueIcon::DIRECTORY,
                new File(public_path('images/mola/site/ministry/'.$icon->value.'.svg')),
                $icon->value.'.svg',
                'public',
            ) === false) {
                throw new RuntimeException("Could not store the Ministry value icon [{$icon->value}].");
            }
        }

        if (ContentPage::query()->where('slug', ContentPage::MINISTRY_OVERVIEW)->exists()) {
            return;
        }

        $images = [];
        foreach (['vision' => 'womens-day.webp', 'mission' => 'al-mahrouq.webp', 'poster' => 'legal-forum.webp'] as $key => $filename) {
            $path = Storage::putFileAs(
                'content-pages/ministry-overview',
                new File(__DIR__.'/assets/news/'.$filename),
                $key.'.webp',
                'public',
            );

            if ($path === false) {
                throw new RuntimeException("Could not store the Ministry overview image [{$key}].");
            }

            $images[$key] = $path;
        }

        $blocks = [
            [
                'layout' => 'text',
                'title' => ['ar' => 'نبذة عن الوزارة', 'en' => 'About the Ministry'],
                'body' => [
                    'ar' => <<<'AR'
وزارة الشؤون القانونية إحدى وزارات حكومة الجمهورية اليمنية، وهي الجهة المختصة بالشأن القانوني والتشريعي للدولة، ومقرها العاصمة المؤقتة عدن.

تمارس الوزارة اختصاصاتها وفقًا للائحتها التنظيمية الصادرة بالقرار الجمهوري رقم (46) لسنة 1993م وتعديلاتها، وقانون قضايا الدولة رقم (30) لسنة 1996م، والقانون المنظم للجريدة الرسمية.

وتهدف إلى تعزيز الشرعية الدستورية والنظام القانوني، وحماية حقوق الدولة ومصالحها، من خلال إعداد مشروعات التشريعات ومراجعتها، وإبداء الرأي والفتوى القانونية، والإنابة عن الدولة في قضاياها داخل اليمن وخارجه، وإصدار الجريدة الرسمية، والإشراف على الإدارات القانونية في الجهات الحكومية.
AR,
                    'en' => <<<'EN'
The Ministry of Legal Affairs is part of the Government of the Republic of Yemen. It is responsible for the state's legal and legislative affairs and is based in Aden, the temporary capital.

The ministry exercises its functions under its organizational regulations issued by Republican Decree No. 46 of 1993, as amended, the State Litigation Law No. 30 of 1996, and the law governing the Official Gazette.

The ministry works to strengthen constitutional legitimacy and the legal system and protect the state's rights and interests. It drafts and reviews legislation, issues legal opinions, represents the state in litigation in Yemen and abroad, publishes the Official Gazette, and oversees legal departments in government bodies.
EN,
                ],
            ],
            [
                'layout' => 'vision',
                'title' => ['ar' => 'رؤيتنا', 'en' => 'Our vision'],
                'body' => [
                    'ar' => 'وزارة رائدة في ترسيخ سيادة القانون، وتطوير المنظومة التشريعية، وتعزيز الحوكمة القانونية لخدمة الدولة والمجتمع.',
                    'en' => 'A ministry that leads in upholding the rule of law, developing the legislative system, and strengthening legal governance to serve the state and society.',
                ],
                'image' => $images['vision'],
            ],
            [
                'layout' => 'mission',
                'title' => ['ar' => 'رسالتنا', 'en' => 'Our mission'],
                'body' => [
                    'ar' => 'نعمل على إعداد ومراجعة وصياغة التشريعات، وتقديم الرأي والمشورة القانونية، وتمثيل الدولة في القضايا، ونشر الوعي القانوني.',
                    'en' => 'We draft and review legislation, provide legal opinions and advice, represent the state in litigation, and promote legal awareness.',
                ],
                'image' => $images['mission'],
            ],
            [
                'layout' => 'values',
                'title' => ['ar' => 'قيمنا', 'en' => 'Our values'],
                'items' => [
                    [
                        'title' => ['ar' => 'سيادة القانون', 'en' => 'Rule of law'],
                        'body' => ['ar' => 'تعزيز احترام القانون وتطبيقه بعدالة.', 'en' => 'Promote respect for the law and its fair application.'],
                        'icon_path' => MinistryValueIcon::Shield->path(),
                    ],
                    [
                        'title' => ['ar' => 'العدالة', 'en' => 'Justice'],
                        'body' => ['ar' => 'الإنصاف وحماية الحقوق والمصالح.', 'en' => 'Uphold fairness and protect rights and interests.'],
                        'icon_path' => MinistryValueIcon::Scale->path(),
                    ],
                    [
                        'title' => ['ar' => 'النزاهة', 'en' => 'Integrity'],
                        'body' => ['ar' => 'الصدق والمهنية في العمل القانوني.', 'en' => 'Act with honesty and professionalism in legal work.'],
                        'icon_path' => MinistryValueIcon::Medal->path(),
                    ],
                    [
                        'title' => ['ar' => 'الكفاءة', 'en' => 'Efficiency'],
                        'body' => ['ar' => 'جودة الأداء وحسن إنجاز الأعمال.', 'en' => 'Deliver quality work and carry out responsibilities effectively.'],
                        'icon_path' => MinistryValueIcon::Case->path(),
                    ],
                ],
            ],
            [
                'layout' => 'video',
                'title' => ['ar' => 'صورة تعريفية عن الوزارة', 'en' => 'Ministry overview image'],
                'image' => $images['poster'],
            ],
        ];

        ContentPage::query()->firstOrCreate(['slug' => ContentPage::MINISTRY_OVERVIEW], [
            'id' => 1,
            'title' => ['ar' => 'الوزارة', 'en' => 'The Ministry'],
            'summary' => ['ar' => 'تعرّف على وزارة الشؤون القانونية', 'en' => 'Learn about the Ministry of Legal Affairs'],
            'published' => true,
            'sort_order' => 1,
            'content' => array_map(MinistrySection::block(...), $blocks),
        ]);
    }
}
