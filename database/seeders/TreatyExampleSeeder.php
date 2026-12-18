<?php

namespace Database\Seeders;

use App\Enums\LegalCatalog;
use App\Enums\RatificationStatus;
use App\Models\LegalDocument;
use App\Models\LegislationCategory;
use App\Models\LegislationDocumentType;
use App\Models\Organization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TreatyExampleSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->call(TreatyCategorySeeder::class);

            $council = Organization::firstOrCreate(['name->ar' => 'مجلس الوزراء'], [
                'name' => ['ar' => 'مجلس الوزراء', 'en' => 'Council of Ministers'],
            ]);
            $partner = Organization::firstOrCreate(['name->ar' => 'جهة شريكة تجريبية'], [
                'name' => ['ar' => 'جهة شريكة تجريبية', 'en' => 'Sample partner organization'],
            ]);
            $type = LegislationDocumentType::firstOrCreate(['catalog' => LegalCatalog::Treaties->value, 'name->ar' => 'معاهدة تعاون'], [
                'name' => ['ar' => 'معاهدة تعاون', 'en' => 'Cooperation treaty'],
            ]);

            foreach ([
                ['regional-legal-cooperation-example', 'معاهدات إقليمية', 'معاهدة التعاون القانوني الإقليمي', 'Regional Legal Cooperation Treaty', 2024],
                ['bilateral-judicial-cooperation-example', 'معاهدات ثنائية', 'معاهدة التعاون القضائي الثنائي', 'Bilateral Judicial Cooperation Treaty', 2023],
            ] as [$slug, $categoryName, $arabicTitle, $englishTitle, $year]) {
                $category = LegislationCategory::query()->where('catalog', LegalCatalog::Treaties->value)->where('name->ar', $categoryName)->sole();
                $treaty = LegalDocument::firstOrCreate(['slug' => $slug], [
                    'title' => ['ar' => $arabicTitle, 'en' => $englishTitle],
                    'summary' => ['ar' => 'بيانات تجريبية لمعاينة عرض المعاهدات.', 'en' => 'Sample content for previewing the treaties catalog.'],
                    'subject' => ['ar' => 'التعاون القانوني', 'en' => 'Legal cooperation'],
                    'signed_year' => $year,
                    'catalog' => LegalCatalog::Treaties,
                    'category_id' => $category->id,
                    'document_type_id' => $type->id,
                    'issuing_organization_id' => $council->id,
                    'ratification_status' => RatificationStatus::Pending,
                    'is_active' => true,
                ]);

                if ($treaty->wasRecentlyCreated) {
                    $treaty->agreementParties()->attach([$council->id, $partner->id]);
                    $treaty->sections()->create([
                        'number' => 1,
                        'sort_order' => 1,
                        'title' => ['ar' => 'أحكام عامة', 'en' => 'General provisions'],
                    ])->articles()->create([
                        'number' => 1,
                        'title' => ['ar' => 'مجال التعاون', 'en' => 'Scope of cooperation'],
                        'body' => [
                            'ar' => 'نص تجريبي يعرض موضع بنود المعاهدة في صفحة التفاصيل.',
                            'en' => 'Sample text showing where treaty provisions appear on the detail page.',
                        ],
                    ]);
                }
            }
        });
    }
}
