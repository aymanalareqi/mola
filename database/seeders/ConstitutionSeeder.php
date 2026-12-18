<?php

namespace Database\Seeders;

use App\Models\LegalDocument;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConstitutionSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $document = LegalDocument::query()->firstOrCreate(['slug' => LegalDocument::CONSTITUTION], [
                'title' => ['ar' => 'دستور الجمهورية اليمنية', 'en' => 'Constitution of the Republic of Yemen'],
                'summary' => ['ar' => 'وثيقة دستورية | مرجع تشريعي', 'en' => 'Constitutional document | Legislative reference'],
                'is_active' => true,
            ]);

            if (! $document->wasRecentlyCreated) {
                return;
            }

            $chapters = [
                ['ar' => 'المبادئ العامة', 'en' => 'General Principles'],
                ['ar' => 'أسس المجتمع', 'en' => 'Foundations of Society'],
                ['ar' => 'تنظيم سلطات الدولة', 'en' => 'Organization of State Powers'],
            ];

            foreach ($chapters as $index => $title) {
                $section = $document->sections()->create([
                    'number' => $index + 1,
                    'title' => $title,
                    'sort_order' => $index + 1,
                ]);

                if ($index === 0) {
                    foreach ([1, 2, 3] as $number) {
                        $section->articles()->create([
                            'number' => $number,
                            'body' => [
                                'ar' => 'يظهر هنا النص الرسمي لهذه المادة من الدستور اليمني، وفق النسخة التي تعتمدها الوزارة.',
                                'en' => 'The official text of this article will appear here once the Ministry provides its approved version.',
                            ],
                        ]);
                    }
                }
            }
        });
    }
}
