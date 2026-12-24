<?php

namespace Database\Seeders;

use App\Models\ElectronicService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ElectronicServiceSeeder extends Seeder
{
    public function run(): void
    {
        $coverPath = 'electronic-services/notarization.webp';
        $disk = Storage::disk('uploads');

        if (! $disk->exists($coverPath)) {
            $cover = file_get_contents(public_path('images/mola/site/services/notarization.webp'));
            if ($cover === false || ! $disk->put($coverPath, $cover, 'public')) {
                throw new RuntimeException('Could not store the notarization service cover.');
            }
        }

        foreach ([
            [
                'slug' => 'notarization',
                'title' => [
                    'ar' => 'خدمة التوثيق',
                    'en' => 'Notarization service',
                ],
                'summary' => [
                    'ar' => 'تعرّف على خدمة توثيق المستندات والوثائق والمحررات القانونية.',
                    'en' => 'Learn about the service for notarizing legal documents and instruments.',
                ],
                'description' => [
                    'ar' => 'تُعنى خدمة التوثيق بتوثيق المستندات والوثائق والمحررات القانونية وفقًا للتشريعات واللوائح والإجراءات المعتمدة، بما يسهم في تعزيز موثوقيتها وحفظ الحقوق والمصالح القانونية للأفراد والجهات الحكومية والمؤسسات.'."\n\n".'وتهدف الخدمة إلى تنظيم إجراءات التوثيق القانوني، والتحقق من استيفاء الوثائق للمتطلبات والشروط اللازمة، وضمان سلامة الإجراءات المتبعة، بما يعزز الثقة في المعاملات والوثائق القانونية ويحد من النزاعات المرتبطة بها.',
                    'en' => 'The notarization service covers legal documents and instruments under the applicable legislation, regulations, and procedures. It helps establish their reliability and protect the legal interests of individuals, public authorities, and institutions.'."\n\n".'The service organizes the notarization process and checks that documents meet the applicable requirements and conditions.',
                ],
                'cover_path' => $coverPath,
                'accepts_requests' => false,
                'sort_order' => 1,
                'published' => true,
            ],
            [
                'slug' => 'draft-law-review',
                'title' => [
                    'ar' => 'طلب مراجعة مشروع قانون',
                    'en' => 'Request a draft law review',
                ],
                'summary' => [
                    'ar' => 'تعرّف على خدمة مراجعة مسودة مشروع قانون وصياغتها.',
                    'en' => 'Learn about the review of draft legislation and its wording.',
                ],
                'description' => [
                    'ar' => 'تتناول المراجعة مسودة مشروع قانون محددة، بما يشمل أحكامها وصياغتها التشريعية. للاستفسار عن تقديم المشروع والوثائق المرافقة له، تواصل مع الوزارة.',
                    'en' => 'This service concerns the review of a specific draft law, including its provisions and legislative wording. Contact the Ministry for information on how to submit the draft and its supporting documents.',
                ],
                'cover_path' => null,
                'accepts_requests' => false,
                'sort_order' => 2,
                'published' => true,
            ],
            [
                'slug' => 'legal-document-notarization',
                'title' => [
                    'ar' => 'طلب توثيق مستند قانوني',
                    'en' => 'Request legal document notarization',
                ],
                'summary' => [
                    'ar' => 'تعرّف على كيفية الاستفسار عن توثيق مستند قانوني محدد.',
                    'en' => 'Find out how to ask about notarizing a specific legal document.',
                ],
                'description' => [
                    'ar' => 'تخص هذه الخدمة طلب توثيق مستند قانوني بعينه. للاستفسار عن إجراءات التقديم والوثائق المطلوبة بحسب نوع المستند، تواصل مع الوزارة.',
                    'en' => 'This service concerns a request to notarize a specific legal document. Contact the Ministry for the submission process and the requirements for your document type.',
                ],
                'cover_path' => null,
                'accepts_requests' => false,
                'sort_order' => 3,
                'published' => true,
            ],
            [
                'slug' => ElectronicService::CONSULTATION,
                'title' => [
                    'ar' => 'طلب استشارة قانونية',
                    'en' => 'Request a legal consultation',
                ],
                'summary' => [
                    'ar' => 'أرسل استفسارك القانوني إلى الوزارة وبيّن الموضوع الذي تحتاج إلى استشارة بشأنه.',
                    'en' => 'Send the Ministry your legal question and describe the matter you need advice on.',
                ],
                'description' => [
                    'ar' => 'اكتب بيانات التواصل وموضوع الاستشارة وتفاصيلها لإرسال الطلب إلى الوزارة.',
                    'en' => 'Enter your contact details, subject, and question to send a request to the Ministry.',
                ],
                'cover_path' => null,
                'accepts_requests' => true,
                'sort_order' => 4,
                'published' => true,
            ],
        ] as $service) {
            ElectronicService::query()->firstOrCreate(['slug' => $service['slug']], $service);
        }
    }
}
