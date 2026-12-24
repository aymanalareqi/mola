<?php

namespace Database\Seeders;

use App\Enums\LegalCatalog;
use App\Models\LegalDocument;
use App\Models\LegislationCategory;
use App\Models\Organization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LawExampleSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $council = Organization::firstOrCreate(['name->ar' => 'مجلس الوزراء'], [
                'name' => ['ar' => 'مجلس الوزراء', 'en' => 'Council of Ministers'],
            ]);
            $governmentAgency = Organization::firstOrCreate(['name->ar' => 'جهة حكومية'], [
                'name' => ['ar' => 'جهة حكومية', 'en' => 'Government agency'],
            ]);

            $examples = [
                [
                    'slug' => 'government-services-example',
                    'category' => ['ar' => 'تشريع إداري', 'en' => 'Administrative legislation'],
                    'title' => ['ar' => 'قانون تنظيم الخدمات الحكومية', 'en' => 'Government Services Regulation Law'],
                    'summary' => ['ar' => 'تنظيم الإجراءات الإدارية وآليات تقديم الخدمات العامة.', 'en' => 'Administrative procedures and delivery of public services.'],
                    'document_number' => '12',
                    'issued_year' => 2024,
                    'issuing_organization_id' => $council->id,
                ],
                [
                    'slug' => 'human-resources-example',
                    'category' => ['ar' => 'تشريع وظيفي', 'en' => 'Employment legislation'],
                    'title' => ['ar' => 'قانون إدارة الموارد البشرية', 'en' => 'Human Resources Management Law'],
                    'summary' => ['ar' => 'قواعد إدارة الموارد البشرية وتطوير الأداء المؤسسي.', 'en' => 'Human resources management and institutional performance.'],
                    'document_number' => '08',
                    'issued_year' => 2023,
                    'issuing_organization_id' => $governmentAgency->id,
                ],
                [
                    'slug' => 'electronic-records-example',
                    'category' => ['ar' => 'تشريع تقني', 'en' => 'Technical legislation'],
                    'title' => ['ar' => 'قانون المعاملات والسجلات الإلكترونية', 'en' => 'Electronic Transactions and Records Law'],
                    'summary' => ['ar' => 'تنظيم السجلات الرقمية والمعاملات الإلكترونية.', 'en' => 'Digital records and electronic transactions.'],
                    'document_number' => '17',
                    'issued_year' => 2022,
                    'issuing_organization_id' => $council->id,
                ],
            ];

            foreach ($examples as $example) {
                $category = LegislationCategory::firstOrCreate(['catalog' => LegalCatalog::Laws->value, 'name->ar' => $example['category']['ar']], ['name' => $example['category']]);
                $slug = $example['slug'];
                unset($example['category'], $example['slug']);

                $law = LegalDocument::firstOrCreate(['slug' => $slug], [
                    ...$example,
                    'catalog' => LegalCatalog::Laws,
                    'category_id' => $category->id,
                    'published' => true,
                ]);

                if ($law->wasRecentlyCreated && $slug === 'government-services-example') {
                    $this->seedSampleArticles($law);
                }
            }
        });
    }

    private function seedSampleArticles(LegalDocument $law): void
    {
        $chapter = $law->sections()->create([
            'number' => 1,
            'sort_order' => 1,
            'title' => ['ar' => 'الفصل الأول — أحكام عامة', 'en' => 'Chapter One — General Provisions'],
        ]);

        $chapter->articles()->createMany([
            [
                'number' => 1,
                'title' => ['ar' => 'التعاريف', 'en' => 'Definitions'],
                'body' => [
                    'ar' => 'يقصد بالمصطلحات الواردة في هذا القانون المعاني المحددة لها في اللائحة التنفيذية، ما لم يقتض السياق خلاف ذلك.',
                    'en' => 'Terms used in this law have the meanings given in its implementing regulations unless the context requires otherwise.',
                ],
            ],
            [
                'number' => 2,
                'title' => ['ar' => 'نطاق التطبيق', 'en' => 'Scope'],
                'body' => [
                    'ar' => 'تسري أحكام هذا القانون على إجراءات تقديم الخدمات الحكومية وتنظيمها في الجهات المختصة، وفقًا لما تحدده الأنظمة النافذة.',
                    'en' => 'This law applies to the delivery and administration of government services by the competent authorities in accordance with the applicable regulations.',
                ],
            ],
            [
                'number' => 3,
                'title' => ['ar' => 'المبادئ العامة', 'en' => 'General principles'],
                'body' => [
                    'ar' => 'تلتزم الجهات المعنية بمبادئ الوضوح وتيسير الإجراءات وحفظ الوثائق وضمان سهولة الوصول إلى المعلومات والخدمات.',
                    'en' => 'The relevant authorities must ensure clarity, simplify procedures, preserve records, and facilitate access to information and services.',
                ],
            ],
            [
                'number' => 4,
                'title' => ['ar' => 'الإجراءات', 'en' => 'Procedures'],
                'body' => [
                    'ar' => 'تحدد الجهات المختصة الإجراءات والاشتراطات اللازمة لكل خدمة، وتعمل على نشرها وتحديثها من خلال القنوات الرسمية المعتمدة.',
                    'en' => 'The competent authorities set, publish, and update the procedures and requirements for each service through the approved official channels.',
                ],
            ],
        ]);
    }
}
