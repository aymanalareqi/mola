<?php

namespace Database\Seeders;

use App\Enums\LegalCatalog;
use App\Models\LegalDocument;
use App\Models\LegislationDocumentType;
use App\Models\Organization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegulationExampleSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $council = Organization::firstOrCreate(['name->ar' => 'مجلس الوزراء'], [
                'name' => ['ar' => 'مجلس الوزراء', 'en' => 'Council of Ministers'],
            ]);
            $agency = Organization::firstOrCreate(['name->ar' => 'جهة حكومية'], [
                'name' => ['ar' => 'جهة حكومية', 'en' => 'Government agency'],
            ]);
            $executive = LegislationDocumentType::firstOrCreate(['catalog' => LegalCatalog::Regulations->value, 'name->ar' => 'لائحة تنفيذية'], [
                'name' => ['ar' => 'لائحة تنفيذية', 'en' => 'Implementing regulation'],
            ]);
            $administrative = LegislationDocumentType::firstOrCreate(['catalog' => LegalCatalog::Regulations->value, 'name->ar' => 'لائحة تنظيمية'], [
                'name' => ['ar' => 'لائحة تنظيمية', 'en' => 'Administrative regulation'],
            ]);

            $procedure = LegalDocument::firstOrCreate(['slug' => 'government-services-procedures-example'], [
                'title' => ['ar' => 'لائحة إجراءات الخدمات الحكومية', 'en' => 'Government Services Procedures Regulation'],
                'document_number' => '12',
                'issued_year' => 2024,
                'issuing_organization_id' => $council->id,
                'catalog' => LegalCatalog::Regulations,
                'document_type_id' => $executive->id,
                'implemented_law_id' => LegalDocument::query()->laws()->where('slug', 'government-services-example')->value('id'),
                'is_active' => true,
            ]);

            LegalDocument::firstOrCreate(['slug' => 'government-departments-example'], [
                'title' => ['ar' => 'لائحة أعمال الإدارات الحكومية', 'en' => 'Government Departments Regulation'],
                'summary' => [
                    'ar' => 'تنظيم الإجراءات الإدارية وآليات تقديم الخدمات العامة.',
                    'en' => 'Administrative procedures and delivery of public services.',
                ],
                'document_number' => '08',
                'issued_year' => 2023,
                'issuing_organization_id' => $agency->id,
                'catalog' => LegalCatalog::Regulations,
                'document_type_id' => $administrative->id,
                'is_active' => true,
            ]);

            if ($procedure->wasRecentlyCreated) {
                $chapter = $procedure->sections()->create([
                    'number' => 1,
                    'sort_order' => 1,
                    'title' => ['ar' => 'الفصل الأول — تفصيل اللائحة', 'en' => 'Chapter One — Regulation details'],
                ]);

                $chapter->articles()->createMany([
                    [
                        'number' => 1,
                        'body' => [
                            'ar' => 'تعرض المادة الأولى من اللائحة التنفيذية وفق نصها الأصلي عند نشر الوثيقة.',
                            'en' => 'The first article of the implementing regulation is shown as written when the document is published.',
                        ],
                    ],
                    [
                        'number' => 2,
                        'body' => [
                            'ar' => 'توضح الإجراءات التنفيذية المعتمدة لكل خدمة أو جهة بحسب الوثيقة الرسمية.',
                            'en' => 'The approved procedures for each service or authority follow the official document.',
                        ],
                    ],
                    [
                        'number' => 3,
                        'body' => [
                            'ar' => 'يتم الربط بين اللائحة والقانون المرتبط بها مع بيان أرقامهما وتواريخهما.',
                            'en' => 'The regulation references the law it implements, including their numbers and dates.',
                        ],
                    ],
                ]);
            }
        });
    }
}
