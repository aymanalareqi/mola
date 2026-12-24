<?php

namespace Database\Seeders;

use App\Enums\PublicationType;
use App\Models\Publication;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PublicationExampleSeeder extends Seeder
{
    public function run(): void
    {
        $examples = [
            ['study-methodology', PublicationType::Research, 'منهجية البحث العلمي', 'Scientific research methodology'],
            ['study-collection', PublicationType::Research, 'دراسات وأبحاث', 'Studies and research collection'],
            ['study-fundamentals', PublicationType::Research, 'أساسيات الدراسة', 'Fundamentals of research'],
            ['guide-legislative-drafting', PublicationType::Guides, 'دليل إعداد وصياغة التشريعات', 'Guide to legislative drafting'],
            ['guide-annual-report', PublicationType::Guides, 'التقرير السنوي لأعمال الوزارة', 'Ministry annual report'],
            ['guide-methodology', PublicationType::Guides, 'منهجية الدراسات والبحوث', 'Studies and research guide'],
        ];

        $disk = Storage::disk('uploads');
        $privateDisk = Storage::disk('local');

        foreach ($examples as [$slug, $type, $arabic, $english]) {
            $path = "publications/covers/{$slug}.webp";

            if (! $disk->exists($path)) {
                $cover = file_get_contents(__DIR__."/assets/publications/{$slug}.webp");

                if ($cover === false || ! $disk->put($path, $cover)) {
                    throw new RuntimeException("Unable to copy the example publication cover for {$slug}.");
                }
            }

            $publication = Publication::firstOrCreate(['slug' => $slug], [
                'type' => $type,
                'title' => ['ar' => $arabic, 'en' => $english],
                'cover_path' => $path,
                'published_at' => now(),
            ]);

            $filename = "{$slug}.pdf";
            $pdfPath = Publication::FILE_DIRECTORY.'/'.$filename;
            if ($publication->file_path !== null && $publication->file_path !== $pdfPath) {
                continue;
            }

            if (! $privateDisk->exists($pdfPath) && $privateDisk->putFileAs(
                Publication::FILE_DIRECTORY,
                new File(__DIR__.'/assets/publications/'.$filename),
                $filename,
            ) === false) {
                throw new RuntimeException("Unable to copy the example publication PDF for {$slug}.");
            }

            Publication::query()->whereKey($publication->id)->whereNull('file_path')->update(['file_path' => $pdfPath]);
        }
    }
}
