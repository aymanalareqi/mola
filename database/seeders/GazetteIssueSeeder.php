<?php

namespace Database\Seeders;

use App\Models\GazetteIssue;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class GazetteIssueSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            1 => ['212', '2026-11-26', 'الثاني', 'Second', 'sample-second.webp'],
            2 => ['213', '2026-12-01', 'الثالث', 'Third', 'sample-standard.webp'],
            3 => ['214', '2026-12-08', 'الرابع', 'Fourth', 'sample-special.webp'],
            4 => ['215', '2026-12-15', 'الخامس', 'Fifth', 'sample-standard.webp'],
        ];

        foreach ($samples as $id => [$number, $date, $arabicOrder, $englishOrder, $filename]) {
            $slug = "sample-gazette-{$number}";

            if (GazetteIssue::query()->whereKey($id)->orWhere('slug', $slug)->exists()) {
                continue;
            }

            $coverPath = 'gazette/covers/'.$filename;

            if (! Storage::exists($coverPath) && Storage::putFileAs(
                'gazette/covers',
                new File(__DIR__.'/assets/gazette/'.$filename),
                $filename,
                'public',
            ) === false) {
                throw new RuntimeException('Could not store the sample Official Gazette cover.');
            }

            GazetteIssue::query()->firstOrCreate(['id' => $id], [
                'issue_number' => $number,
                'slug' => $slug,
                'title' => [
                    'ar' => "العدد التجريبي {$arabicOrder} للجريدة الرسمية",
                    'en' => "{$englishOrder} sample issue of the Official Gazette",
                ],
                'description' => [
                    'ar' => 'عدد تجريبي لعرض بيانات النشر والغلاف في أرشيف الجريدة الرسمية.',
                    'en' => 'A sample issue showing the cover and publication details in the Official Gazette archive.',
                ],
                'published_on' => $date,
                'cover_path' => $coverPath,
                'is_active' => true,
            ]);
        }
    }
}
