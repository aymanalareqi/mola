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

class AgreementExampleSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->call(AgreementCategorySeeder::class);
            $council = $this->organization('مجلس الوزراء', 'Council of Ministers');
            $education = $this->organization('وزارة التربية والتعليم', 'Ministry of Education');
            $economy = $this->organization('وزارة الاقتصاد', 'Ministry of Economy');

            $examples = [
                [
                    'slug' => 'legal-administrative-cooperation-example',
                    'category' => 'اتفاقيات ثنائية',
                    'type' => ['ar' => 'اتفاقية تعاون', 'en' => 'Cooperation agreement'],
                    'title' => ['ar' => 'اتفاقية التعاون القانوني والإداري', 'en' => 'Legal and Administrative Cooperation Agreement'],
                    'summary' => ['ar' => 'تبادل الخبرات والممارسات في العمل القانوني.', 'en' => 'Exchange of expertise and practices in legal work.'],
                    'subject' => ['ar' => 'التعاون القانوني', 'en' => 'Legal cooperation'],
                    'document_number' => '08',
                    'signed_year' => 2024,
                    'ratification_status' => RatificationStatus::Ratified,
                ],
                [
                    'slug' => 'legislation-memorandum-example',
                    'category' => 'اتفاقيات إقليمية',
                    'type' => ['ar' => 'مذكرة تفاهم', 'en' => 'Memorandum of understanding'],
                    'title' => ['ar' => 'مذكرة تفاهم في إعداد التشريعات', 'en' => 'Memorandum on Legislative Drafting'],
                    'summary' => ['ar' => 'التعاون في مجالات الصياغة القانونية والبحوث.', 'en' => 'Cooperation in legal drafting and research.'],
                    'document_number' => '09',
                    'signed_year' => 2023,
                    'ratification_status' => RatificationStatus::Pending,
                ],
                [
                    'slug' => 'arbitration-cooperation-example',
                    'category' => 'اتفاقيات دولية',
                    'type' => ['ar' => 'اتفاقية تعاون', 'en' => 'Cooperation agreement'],
                    'title' => ['ar' => 'اتفاقية التعاون في التحكيم', 'en' => 'Arbitration Cooperation Agreement'],
                    'summary' => ['ar' => 'تبادل الخبرات في إجراءات التحكيم.', 'en' => 'Exchange of expertise in arbitration procedures.'],
                    'document_number' => '12',
                    'signed_year' => 2022,
                ],
            ];

            foreach ($examples as $example) {
                $slug = $example['slug'];

                if (LegalDocument::where('slug', $slug)->exists()) {
                    continue;
                }

                $category = LegislationCategory::query()->where('catalog', LegalCatalog::Agreements->value)->where('name->ar', $example['category'])->firstOrFail();
                $type = LegislationDocumentType::firstOrCreate(['catalog' => LegalCatalog::Agreements->value, 'name->ar' => $example['type']['ar']], ['name' => $example['type']]);
                unset($example['category'], $example['type']);

                $agreement = LegalDocument::create([
                    ...$example,
                    'catalog' => LegalCatalog::Agreements,
                    'category_id' => $category->id,
                    'document_type_id' => $type->id,
                    'issuing_organization_id' => $council->id,
                    'published' => true,
                ]);
                $agreement->agreementParties()->attach([$education->id, $economy->id]);

                if ($slug === 'legal-administrative-cooperation-example') {
                    $this->seedProvisions($agreement);
                }
            }
        });
    }

    private function organization(string $arabic, string $english): Organization
    {
        return Organization::firstOrCreate(
            ['name->ar' => $arabic],
            ['name' => ['ar' => $arabic, 'en' => $english]],
        );
    }

    private function seedProvisions(LegalDocument $agreement): void
    {
        $chapter = $agreement->sections()->create([
            'number' => 1,
            'sort_order' => 1,
            'title' => ['ar' => 'الفصل الأول — بنود الاتفاقية', 'en' => 'Chapter One — Agreement provisions'],
        ]);

        $chapter->articles()->createMany([
            [
                'number' => 1,
                'title' => ['ar' => 'موضوع التعاون', 'en' => 'Scope of cooperation'],
                'body' => [
                    'ar' => 'تبادل المعرفة والمعلومات القانونية والتجارب الفنية بين الأطراف المعنية.',
                    'en' => 'Exchange of legal knowledge, information, and technical expertise between the parties.',
                ],
            ],
            [
                'number' => 2,
                'title' => ['ar' => 'مجالات التعاون', 'en' => 'Areas of cooperation'],
                'body' => [
                    'ar' => 'توضح الإجراءات التنفيذية المعتمدة لكل خدمة أو جهة بحسب الوثيقة الرسمية.',
                    'en' => 'The official document sets out the procedures adopted for each service or organization.',
                ],
            ],
            [
                'number' => 3,
                'title' => ['ar' => 'أحكام عامة', 'en' => 'General provisions'],
                'body' => [
                    'ar' => 'توضح هنا المواد المعتمدة عند رفع الاتفاقية الأصلية في النظام.',
                    'en' => 'The adopted provisions appear here when the original agreement is uploaded.',
                ],
            ],
        ]);
    }
}
