<?php

namespace Database\Seeders;

use App\Enums\MediaPostStatus;
use App\Models\GalleryAlbum;
use App\Models\GalleryVideo;
use App\Models\PressRelease;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class MediaCenterExampleSeeder extends Seeder
{
    public function run(): void
    {
        $releases = [
            ['gazette-publication-procedures', '2026-11-26', 'وزارة الشؤون القانونية تصدر توضيحًا بشأن إجراءات نشر التشريعات في الجريدة الرسمية', 'Ministry clarifies procedures for publishing legislation in the Official Gazette', 'توضح الوزارة أهمية النشر الرسمي للتشريعات والرجوع إلى الجريدة الرسمية بوصفها مصدرًا للاطلاع على النصوص المنشورة.', 'The ministry explains the role of the Official Gazette as a source for published legislation.'],
            ['financial-transparency-initiative', '2026-12-01', 'الهيئة العامة للرقابة المالية تطلق مبادرة لتعزيز الشفافية في السوق المالي', 'Financial regulator launches a financial-market transparency initiative', 'تؤكد الهيئة أهمية الشفافية في الإفصاحات المالية والاطلاع على البيانات والتقارير المعلنة.', 'The authority highlights the importance of transparent disclosures and published reports.'],
            ['urban-safety-plan', '2026-12-05', 'وزارة الداخلية تعلن عن خطة جديدة لتعزيز الأمن في المناطق الحضرية', 'Interior Ministry announces an urban safety plan', 'تسعى الخطة إلى تحسين مستوى الأمن من خلال زيادة عدد الدوريات وتطوير تقنيات المراقبة.', 'The plan aims to improve urban safety by increasing patrols and improving monitoring.'],
            ['economic-annual-report', '2026-12-10', 'الهيئة الوطنية للإحصاء تصدر تقريرها السنوي عن الوضع الاقتصادي', 'National statistics authority releases its annual economic report', 'يتضمن التقرير مؤشرات اقتصادية توضح نمو الناتج المحلي الإجمالي وتوجهات السوق.', 'The report summarizes economic indicators, growth and market trends.'],
        ];

        foreach ($releases as [$slug, $date, $ar, $en, $summaryAr, $summaryEn]) {
            PressRelease::firstOrCreate(['slug' => $slug], [
                'title' => ['ar' => $ar, 'en' => $en],
                'summary' => ['ar' => $summaryAr, 'en' => $summaryEn],
                'body' => [
                    'ar' => "نموذج تجريبي من تصميم المركز الإعلامي.\n\n{$summaryAr}",
                    'en' => "Sample entry from the media center design.\n\n{$summaryEn}",
                ],
                'published_at' => $date,
                'status' => MediaPostStatus::Published,
            ]);
        }

        $photos = [
            'ministry' => $this->store('uploads', 'media/examples/ministry.webp', __DIR__.'/assets/events/agreement.webp'),
            'scales' => $this->store('uploads', 'media/examples/scales.webp', __DIR__.'/assets/media-gallery/scales.webp'),
            'meeting' => $this->store('uploads', 'media/examples/meeting.webp', __DIR__.'/assets/media-gallery/meeting.webp'),
        ];

        foreach (['cooperation', 'training', 'ministry-event'] as $name) {
            $photos[$name] = $this->store('uploads', "media/examples/{$name}.webp", __DIR__."/assets/events/{$name}.webp");
        }

        $clips = [];
        foreach (['scales', 'meeting'] as $clip) {
            $clips[$clip] = $this->store('local', GalleryVideo::FILE_DIRECTORY."/sample-{$clip}.mp4", __DIR__."/assets/media-gallery/{$clip}.mp4");
        }

        $entries = [
            ['ministry-and-legislative-development', 'الوزارة والتطوير التشريعي', 'The ministry and legislative development', 'ministry', 'meeting'],
            ['government-cooperation', 'التعاون بين الجهات الحكومية', 'Cooperation between government bodies', 'scales', 'scales'],
            ['legal-work-forum', 'ملتقى تطوير العمل القانوني والتشريعي', 'Forum for legal and legislative development', 'ministry', 'meeting'],
            ['legal-work-highlights', 'صور من العمل القانوني', 'Highlights of legal work', 'scales', 'scales'],
        ];

        foreach (array_reverse($entries) as [$slug, $ar, $en, $cover, $clip]) {
            $title = ['ar' => $ar, 'en' => $en];
            $description = ['ar' => 'محتوى تجريبي لمعاينة العرض في المركز الإعلامي.', 'en' => 'Sample content for the media center preview.'];

            DB::transaction(function () use ($slug, $title, $description, $cover, $photos): void {
                $album = GalleryAlbum::firstOrCreate(['slug' => $slug], [
                    'title' => $title,
                    'description' => $description,
                    'cover_path' => $photos[$cover],
                    'status' => MediaPostStatus::Published,
                    'published_at' => '2026-11-26 10:00:00',
                ]);

                if ($album->wasRecentlyCreated) {
                    foreach (array_values(array_unique(['meeting', $cover, 'cooperation', 'training', 'ministry-event', 'scales', 'ministry'])) as $index => $image) {
                        $album->photos()->create([
                            'image_path' => $photos[$image],
                            'sort_order' => $index + 1,
                        ]);
                    }
                }
            });

            GalleryVideo::firstOrCreate(['slug' => $slug], [
                'title' => $title,
                'description' => $description,
                'thumbnail_path' => $photos[$cover],
                'video_path' => $clips[$clip],
                'status' => MediaPostStatus::Published,
                'published_at' => '2026-11-26 10:00:00',
            ]);
        }
    }

    private function store(string $diskName, string $path, string $source): string
    {
        $disk = Storage::disk($diskName);

        if (! $disk->exists($path) && $disk->putFileAs(dirname($path), new File($source), basename($path)) === false) {
            throw new RuntimeException("Could not store the example media [{$path}].");
        }

        return $path;
    }
}
