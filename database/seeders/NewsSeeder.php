<?php

namespace Database\Seeders;

use App\Enums\MediaPostStatus;
use App\Models\MediaPost;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            1 => [
                'slug' => 'legal-and-legislative-forum-2026',
                'file' => 'legal-forum.webp',
                'title' => [
                    'ar' => 'وزارة الشؤون القانونية تختتم ملتقى تطوير العمل القانوني والتشريعي لعام 2026',
                    'en' => 'Ministry of Legal Affairs concludes the 2026 Legal and Legislative Development Forum',
                ],
                'summary' => [
                    'ar' => 'ملتقى في عدن لتطوير العمل القانوني وتعزيز التنسيق بين الإدارات القانونية.',
                    'en' => 'A forum in Aden on improving legal work and coordination between government legal departments.',
                ],
                'body' => [
                    'ar' => <<<'AR'
اختُتمت في العاصمة المؤقتة عدن أعمال ملتقى تطوير العمل القانوني والتشريعي لعام 2026، الذي نظمته وزارة الشؤون القانونية، بمشاركة عدد من ممثلي الإدارات القانونية في الوزارات والمؤسسات والجهات الحكومية، بهدف تعزيز كفاءة الأداء القانوني وتطوير آليات إعداد ومراجعة التشريعات.

وشهد الملتقى تقديم عدد من أوراق العمل المتخصصة التي تناولت أسس الصياغة التشريعية الحديثة، وآليات مراجعة مشروعات القوانين واللوائح والقرارات، إلى جانب أهمية توحيد المصطلحات القانونية وتعزيز التنسيق بين الإدارات القانونية في مختلف مؤسسات الدولة.

كما تضمن البرنامج جلسات نقاشية استعرض خلالها المشاركون أبرز التحديات المرتبطة بالعمل القانوني والمؤسسي، وناقشوا عددًا من المقترحات والتوصيات الهادفة إلى تحسين جودة التشريعات وتطوير الإجراءات القانونية ورفع كفاءة الكوادر المتخصصة.

وتناولت جلسات الملتقى مجموعة من المحاور الرئيسية، شملت تعزيز سيادة القانون، وتطوير منظومة التشريعات الوطنية، وإدارة قضايا الدولة، وإعداد وصياغة الاتفاقيات والعقود الحكومية، فضلًا عن أهمية التحول الرقمي في حفظ الوثائق القانونية وإتاحة المعلومات التشريعية.

وأكد المشاركون أهمية تبادل الخبرات وتطوير القدرات المهنية للعاملين في الإدارات القانونية، وتعزيز التعاون المؤسسي بما يسهم في توحيد الإجراءات وتحسين جودة الخدمات القانونية المقدمة للجهات الحكومية.

ويأتي تنظيم هذا الملتقى في إطار جهود وزارة الشؤون القانونية الرامية إلى تطوير العمل القانوني والتشريعي، وتعزيز كفاءة الأداء المؤسسي، وترسيخ مبادئ سيادة القانون وحماية حقوق الدولة ومصالحها، بما يدعم بناء منظومة قانونية حديثة وفاعلة.
AR,
                    'en' => <<<'EN'
The Ministry of Legal Affairs concluded the 2026 Legal and Legislative Development Forum in Aden. Representatives from the legal departments of ministries and other government bodies attended to discuss ways to improve legal work and the drafting and review of legislation.

The forum featured papers on modern legislative drafting, reviewing draft laws and regulations, using consistent legal terminology, and improving coordination between government legal departments.

Participants discussed institutional challenges and ways to improve legislation, legal procedures, and professional skills. They also examined the rule of law, state litigation, government agreements and contracts, and digital access to legislative documents.

Attendees emphasized sharing expertise and strengthening institutional cooperation to improve the legal services provided to government bodies.
EN,
                ],
            ],
            2 => [
                'slug' => 'al-bayda-office-condolences',
                'file' => 'al-bayda.webp',
                'title' => [
                    'ar' => 'وزارة الشؤون القانونية تنعي مدير مكتبها بالبيضاء',
                    'en' => 'Ministry of Legal Affairs mourns its Al Bayda office director',
                ],
                'body' => [
                    'ar' => 'نعت وزارة الشؤون القانونية مدير مكتبها بمحافظة البيضاء.',
                    'en' => 'The Ministry of Legal Affairs mourned the director of its office in Al Bayda Governorate.',
                ],
            ],
            3 => [
                'slug' => 'international-womens-day-in-aden',
                'file' => 'womens-day.webp',
                'title' => [
                    'ar' => 'وزارة الشؤون القانونية تحتفل بيوم المرأة العالمي بعدن',
                    'en' => 'Ministry of Legal Affairs marks International Women’s Day in Aden',
                ],
                'body' => [
                    'ar' => 'احتفلت وزارة الشؤون القانونية بيوم المرأة العالمي في عدن.',
                    'en' => 'The Ministry of Legal Affairs marked International Women’s Day in Aden.',
                ],
            ],
            4 => [
                'slug' => 'ahmed-al-mahrouq-condolences',
                'file' => 'al-mahrouq.webp',
                'title' => [
                    'ar' => 'وزارة الشؤون القانونية وحقوق الإنسان تنعي أحمد المحروق',
                    'en' => 'Ministry of Legal Affairs and Human Rights mourns Ahmed Al Mahrouq',
                ],
                'body' => [
                    'ar' => 'نعت وزارة الشؤون القانونية وحقوق الإنسان أحمد المحروق.',
                    'en' => 'The Ministry of Legal Affairs and Human Rights mourned Ahmed Al Mahrouq.',
                ],
            ],
        ];

        $occupied = MediaPost::query()->whereKey(array_keys($articles))->pluck('type', 'id');
        $articles = collect($articles)->sortBy(fn (array $article, int $id): bool => $occupied->has($id));

        foreach ($articles as $id => $article) {
            if ($occupied->get($id) === MediaPost::TYPE_NEWS || MediaPost::query()->where('slug', $article['slug'])->exists()) {
                continue;
            }

            $filename = $article['file'];
            $path = Storage::putFileAs('news', new File(__DIR__.'/assets/news/'.$filename), $filename, 'public');

            if ($path === false) {
                throw new RuntimeException("Could not store the news cover [{$filename}].");
            }

            $identity = $occupied->has($id) ? ['slug' => $article['slug']] : ['id' => $id];

            MediaPost::query()->firstOrCreate($identity, [
                'slug' => $article['slug'],
                'title' => $article['title'],
                'summary' => $article['summary'] ?? null,
                'body' => $article['body'],
                'cover_path' => $path,
                'status' => MediaPostStatus::Published,
                'published_at' => now()->setDate(2026, 11, 26)->setTime(12, 0)->subMinutes($id - 1),
            ]);
        }

        $this->seedForumAttachments();
    }

    private function seedForumAttachments(): void
    {
        $forum = MediaPost::query()->news()->where('slug', 'legal-and-legislative-forum-2026')
            ->whereNull('news_images')->whereNull('news_videos');

        if (! $forum->exists()) {
            return;
        }

        $photos = [];

        foreach (['news/womens-day.webp', 'ministry/meeting-table.webp', 'news/legal-forum.webp', 'ministry/meeting-council.webp'] as $asset) {
            $file = new File(__DIR__.'/assets/'.$asset);
            $path = Storage::disk('uploads')->putFileAs(MediaPost::NEWS_IMAGE_DIRECTORY, $file, $file->getFilename(), 'public');

            if ($path === false) {
                throw new RuntimeException("Could not store the news photo [{$asset}].");
            }

            $photos[] = $path;
        }

        $video = Storage::disk('local')->putFileAs(
            MediaPost::NEWS_VIDEO_DIRECTORY,
            new File(__DIR__.'/assets/media-gallery/meeting.mp4'),
            'legal-forum-preview.mp4',
        );

        if ($video === false) {
            throw new RuntimeException('Could not store the news video preview.');
        }

        // An empty array means an editor explicitly removed the attachments.
        $forum->update([
            'news_images' => json_encode($photos, JSON_THROW_ON_ERROR),
            'news_videos' => json_encode([['video_source' => 'upload', 'video_path' => $video]], JSON_THROW_ON_ERROR),
        ]);
    }
}
