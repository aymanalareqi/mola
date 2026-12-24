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
            1 => ['212', '2026-11-26', 'الثاني', 'Second', 'sample-second.webp', 1000],
            2 => ['213', '2026-12-01', 'الثالث', 'Third', 'sample-standard.webp', 1250],
            3 => ['214', '2026-12-08', 'الرابع', 'Fourth', 'sample-special.webp', 1500],
            4 => ['215', '2026-12-15', 'الخامس', 'Fifth', 'sample-standard.webp', 1000],
        ];
        $includeDemoPurchases = app()->environment(['local', 'testing']);

        foreach ($samples as $id => [$number, $date, $arabicOrder, $englishOrder, $filename, $price]) {
            $slug = "sample-gazette-{$number}";
            $issue = GazetteIssue::query()->firstWhere('slug', $slug);

            if ($issue === null && GazetteIssue::query()->whereKey($id)->exists()) {
                continue;
            }

            $coverPath = 'gazette/covers/'.$filename;

            if ($issue === null && ! Storage::exists($coverPath) && Storage::putFileAs(
                'gazette/covers',
                new File(__DIR__.'/assets/gazette/'.$filename),
                $filename,
                'public',
            ) === false) {
                throw new RuntimeException('Could not store the sample Official Gazette cover.');
            }

            $issue ??= GazetteIssue::query()->firstOrCreate(['id' => $id], [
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
                'published' => true,
            ]);

            if ($includeDemoPurchases && $issue->slug === $slug) {
                $this->seedPurchaseDetails($issue, $number, $price);
            }
        }

        if ($includeDemoPurchases) {
            $this->callWith(PaymentMethodSeeder::class, ['includeDemoInstructions' => true]);
        }
    }

    private function seedPurchaseDetails(GazetteIssue $issue, string $number, int $price): void
    {
        $filename = "sample-gazette-{$number}.pdf";
        $path = 'gazette/issues/'.$filename;
        $disk = Storage::disk('local');

        if (($issue->pdf_path === null || $issue->pdf_path === $path) && ! $disk->exists($path)
            && $disk->putFileAs('gazette/issues', new File(__DIR__.'/assets/gazette/'.$filename), $filename) === false) {
            throw new RuntimeException("Could not store the sample Official Gazette PDF for issue {$number}.");
        }

        $issue->pdf_path ??= $path;

        if ($issue->price === null && $issue->currency_code === null) {
            $issue->price = $price;
            $issue->currency_code = 'YER';
        }

        if ($issue->isDirty()) {
            $issue->save();
        }
    }
}
