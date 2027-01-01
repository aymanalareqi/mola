<?php

namespace Database\Seeders;

use App\Enums\LegalCatalog;
use App\Models\LegalDocument;
use App\Models\LegislationCategory;
use App\Models\Organization;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DecisionExampleSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->call(DecisionCategorySeeder::class);
            $category = LegislationCategory::where('catalog', LegalCatalog::Decisions->value)
                ->where('name->ar', 'قرارات دولية')->sole();
            $council = Organization::firstOrCreate(['name->ar' => 'مجلس الأمن التابع للأمم المتحدة'], [
                'name' => ['ar' => 'مجلس الأمن التابع للأمم المتحدة', 'en' => 'United Nations Security Council'],
            ]);
            $disk = Storage::disk('local');

            foreach ($this->resolutions() as $resolution) {
                $year = (int) substr($resolution['issued_on'], 0, 4);
                $slug = 'unsc-'.$resolution['document_number'].'-'.$year;
                $filename = $slug.'-ar.pdf';
                $path = 'decisions/'.$filename;
                $decision = LegalDocument::firstOrCreate(['slug' => $slug], [
                    ...$resolution,
                    'catalog' => LegalCatalog::Decisions,
                    'issued_year' => $year,
                    'category_id' => $category->id,
                    'issuing_organization_id' => $council->id,
                    'pdf_path' => $path,
                    'published' => true,
                ]);

                if ($decision->pdf_path === $path && ! $disk->exists($path)
                    && $disk->putFileAs('decisions', new File(__DIR__.'/assets/decisions/'.$filename), $filename) === false) {
                    throw new RuntimeException("Could not store {$filename}.");
                }
            }
        });
    }

    private function resolutions(): array
    {
        return [
            [
                'document_number' => '2140',
                'issued_on' => '2014-02-26',
                'source_url' => 'https://digitallibrary.un.org/record/766144',
                'title' => ['ar' => 'تدابير بحق من يهددون السلام والأمن والاستقرار في اليمن', 'en' => 'Measures against threats to peace, security and stability in Yemen'],
                'summary' => [
                    'ar' => 'أنشأ مجلس الأمن لجنة للجزاءات بشأن اليمن وفريق خبراء لمساعدتها.',
                    'en' => 'The Security Council established a sanctions committee on Yemen and a panel of experts to assist it.',
                ],
                'decision_text' => [
                    'ar' => 'موجز غير رسمي للقرار 2140 (2014). فرض المجلس لمدة سنة حظر سفر على أفراد تحددهم اللجنة وتجميد أموال أفراد وكيانات تحددها. وشملت معايير الإدراج عرقلة الانتقال السياسي في اليمن. يتضمن ملف PDF المرفق النص العربي الرسمي كاملًا.',
                    'en' => 'Unofficial summary of resolution 2140 (2014). The Council imposed a one-year travel ban on designated individuals and froze the assets of designated individuals and entities for the same period. Obstructing the political transition in Yemen was among the grounds for designation. The attached PDF contains the full official Arabic text.',
                ],
            ],
            [
                'document_number' => '2451',
                'issued_on' => '2018-12-21',
                'source_url' => 'https://digitallibrary.un.org/record/1657002',
                'title' => ['ar' => 'دعم تنفيذ اتفاق ستوكهولم وإيفاد فريق أممي متقدم', 'en' => 'Support for the Stockholm Agreement and deployment of a UN advance team'],
                'summary' => [
                    'ar' => 'رحّب المجلس بما اتفقت عليه الأطراف اليمنية في مشاورات السويد في ديسمبر 2018.',
                    'en' => 'The Council welcomed the agreements reached by the Yemeni parties in Sweden in December 2018.',
                ],
                'decision_text' => [
                    'ar' => 'موجز غير رسمي للقرار 2451 (2018). أذن المجلس للأمين العام بإيفاد فريق متقدم لفترة أولية مدتها 30 يومًا لبدء مراقبة وقف إطلاق النار ودعم إعادة انتشار القوات في مدينة الحديدة وموانئ الحديدة والصليف ورأس عيسى. يتضمن ملف PDF المرفق النص العربي الرسمي كاملًا.',
                    'en' => 'Unofficial summary of resolution 2451 (2018). The Council authorized the Secretary-General to deploy an advance team for an initial 30 days to begin monitoring the ceasefire and support the redeployment of forces in Hudaydah city and the ports of Hudaydah, Salif and Ras Issa. The attached PDF contains the full official Arabic text.',
                ],
            ],
            [
                'document_number' => '2452',
                'issued_on' => '2019-01-16',
                'source_url' => 'https://digitallibrary.un.org/record/1660551',
                'title' => ['ar' => 'إنشاء بعثة الأمم المتحدة لدعم اتفاق الحديدة', 'en' => 'Establishment of the United Nations Mission to Support the Hudaydah Agreement'],
                'summary' => [
                    'ar' => 'أنشأ المجلس بعثة سياسية خاصة لدعم تنفيذ الاتفاق المتعلق بمدينة الحديدة وموانئ الحديدة والصليف ورأس عيسى.',
                    'en' => 'The Council established a special political mission to support the agreement covering Hudaydah city and the ports of Hudaydah, Salif and Ras Issa.',
                ],
                'decision_text' => [
                    'ar' => 'موجز غير رسمي للقرار 2452 (2019). حدّد المجلس مدة أولية للبعثة قدرها ستة أشهر. وكلّفها بقيادة لجنة تنسيق إعادة الانتشار ودعم عملها، ومراقبة التزام الأطراف بوقف إطلاق النار وإعادة الانتشار المتبادل للقوات. يتضمن ملف PDF المرفق النص العربي الرسمي كاملًا.',
                    'en' => 'Unofficial summary of resolution 2452 (2019). The Council set an initial six-month mandate for the mission. Its tasks included leading and supporting the Redeployment Coordination Committee and monitoring compliance with the ceasefire and mutual redeployment of forces. The attached PDF contains the full official Arabic text.',
                ],
            ],
        ];
    }
}
