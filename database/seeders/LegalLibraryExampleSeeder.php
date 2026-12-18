<?php

namespace Database\Seeders;

use App\Models\LibraryCategory;
use App\Models\LibraryItem;
use App\Models\Organization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class LegalLibraryExampleSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'legal-book' => ['ar' => 'كتاب قانوني', 'en' => 'Legal book'],
            'reference-book' => ['ar' => 'كتاب مرجعي', 'en' => 'Reference book'],
            'academic-journal' => ['ar' => 'دورية علمية', 'en' => 'Academic journal'],
            'institutional-reference' => ['ar' => 'مرجع مؤسسي', 'en' => 'Institutional reference'],
        ];

        $ids = [];
        foreach ($categories as $key => $name) {
            $ids[$key] = LibraryCategory::firstOrCreate(['key' => $key], [
                'name' => $name,
                'sort_order' => count($ids) + 1,
            ])->id;
        }

        $organization = Organization::firstOrCreate(['name->ar' => 'وزارة الشؤون القانونية'], [
            'name' => ['ar' => 'وزارة الشؤون القانونية', 'en' => 'Ministry of Legal Affairs'],
        ]);

        $examples = [
            ['research-journal', 'academic-journal', 2026, ['ar' => 'مجلة البحوث والدراسات القانونية', 'en' => 'Journal of Legal Research and Studies'], ['ar' => 'البحوث القانونية', 'en' => 'Legal research']],
            ['state-cases', 'institutional-reference', 2025, ['ar' => 'أصول إدارة قضايا الدولة', 'en' => 'Principles of State Litigation'], ['ar' => 'قضايا الدولة', 'en' => 'State litigation']],
            ['legislative-drafting', 'legal-book', 2026, ['ar' => 'مدخل إلى الصياغة التشريعية', 'en' => 'Introduction to Legislative Drafting'], ['ar' => 'الصياغة التشريعية', 'en' => 'Legislative drafting']],
            ['administrative-law', 'reference-book', 2025, ['ar' => 'مبادئ القانون الإداري', 'en' => 'Principles of Administrative Law'], ['ar' => 'القانون الإداري', 'en' => 'Administrative law']],
        ];

        $disk = Storage::disk('uploads');

        foreach ($examples as [$slug, $category, $year, $title, $subject]) {
            $path = "legal-library/covers/{$slug}.webp";

            if (! $disk->exists($path)) {
                $cover = file_get_contents(__DIR__."/assets/legal-library/{$slug}.webp");

                if ($cover === false || ! $disk->put($path, $cover)) {
                    throw new RuntimeException("Unable to copy the sample library cover for {$slug}.");
                }
            }

            LibraryItem::firstOrCreate(['slug' => $slug], [
                'title' => $title,
                'subject' => $subject,
                'summary' => [
                    'ar' => 'مرجع تجريبي لعرض محتوى المكتبة القانونية.',
                    'en' => 'A sample reference for the legal library.',
                ],
                'library_category_id' => $ids[$category],
                'organization_id' => $organization->id,
                'publication_year' => $year,
                'cover_path' => $path,
                'published_at' => now(),
            ]);
        }
    }
}
