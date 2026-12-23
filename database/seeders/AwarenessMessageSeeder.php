<?php

namespace Database\Seeders;

use App\Enums\MediaPostStatus;
use App\Models\AwarenessMessage;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class AwarenessMessageSeeder extends Seeder
{
    public function run(): void
    {
        $legacy = Setting::query()->where('key', 'homepage_awareness')->first();
        $messages = $legacy === null ? $this->defaults() : [];

        $entries = $legacy->value ?? [];
        foreach (array_values(is_array($entries) ? $entries : []) as $index => $entry) {
            $messages['awareness-message-'.($index + 1)] = [
                'image' => 'home-slide-legal-platform.webp',
                'title' => $entry['title'],
                'body' => $entry['description'],
            ];
        }

        $publishedAt = now()->toImmutable();

        foreach ($messages as $slug => $content) {
            $publishedAt = $publishedAt->subSecond();

            if (AwarenessMessage::query()->where('slug', $slug)->exists()) {
                continue;
            }

            $image = $content['image'];
            unset($content['image']);
            $filename = basename($image);
            $path = 'awareness/'.$filename;

            if (! Storage::exists($path)) {
                $stored = Storage::putFileAs('awareness', new File(__DIR__.'/assets/'.$image), $filename, 'public');

                if ($stored === false) {
                    throw new RuntimeException("Could not store the awareness message image [{$image}].");
                }
            }

            AwarenessMessage::query()->firstOrCreate(['slug' => $slug], [
                ...$content,
                'cover_path' => $path,
                'status' => MediaPostStatus::Published,
                'published_at' => $publishedAt,
            ]);
        }
    }

    /** @return array<string, array{image: string, title: array<string, string>, summary?: array<string, string>, body: array<string, string>}> */
    private function defaults(): array
    {
        return [
            'how-to-find-legislation' => [
                'image' => 'home-slide-legal-platform.webp',
                'title' => ['ar' => 'كيف تبحث عن تشريع؟', 'en' => 'How do you find legislation?'],
                'summary' => [
                    'ar' => 'ابدأ باسم التشريع أو رقم القرار، ثم استخدم نوع التشريع وسنة الإصدار لتضييق النتائج.',
                    'en' => 'Start with the title or decision number, then use the document type and year to narrow the results.',
                ],
                'body' => [
                    'ar' => "اكتب اسم التشريع أو جزءًا من عنوانه في البحث العام واختر نطاق «التشريعات». إذا كنت تعرف الرقم، استخدمه لتسهيل العثور على الوثيقة.\n\nيمكنك أيضًا فتح دليل التشريعات واختيار القسم المناسب. استخدم تصنيف الوثيقة أو سنة الإصدار بحسب خيارات القسم، ثم افتح النتيجة لقراءة تفاصيلها.",
                    'en' => "Enter the name of the legislation or part of its title in the site search and select the Legislation scope. If you know the reference number, use it to help find the document.\n\nYou can also open the legislation directory and choose the relevant section. Use the document classification or year filters available in that section, then open a result to view its details.",
                ],
            ],
            'why-the-official-gazette' => [
                'image' => 'gazette/cover.webp',
                'title' => ['ar' => 'لماذا الجريدة الرسمية؟', 'en' => 'Why consult the Official Gazette?'],
                'summary' => [
                    'ar' => 'تضم الجريدة الرسمية النصوص القانونية المنشورة. يمكنك تصفح أعدادها والبحث فيها بحسب السنة والشهر.',
                    'en' => 'The Official Gazette contains published legal texts. You can browse its issues and search by year and month.',
                ],
                'body' => [
                    'ar' => "افتح الجريدة الرسمية من قائمة الموقع، ثم انتقل إلى أرشيف الأعداد. يمكنك البحث برقم العدد أو عنوانه، واختيار سنة النشر أو الشهر لتضييق النتائج.\n\nافتح صفحة العدد للاطلاع على عنوانه ورقم الإصدار وتاريخ النشر والبيانات المتاحة عنه.",
                    'en' => "Open the Official Gazette from the site menu, then visit the issue archive. You can search by issue number or title and filter the results by publication year or month.\n\nOpen an issue to see its title, reference number, publication date, and available information.",
                ],
            ],
            'reliable-legal-sources' => [
                'image' => 'home-slide-legal-library.webp',
                'title' => ['ar' => 'مصادر قانونية موثوقة', 'en' => 'Reliable legal sources'],
                'summary' => [
                    'ar' => 'ارجع إلى الوثائق والأعداد الرسمية المنشورة، وتأكد من النص وتعديلاته عند الاستشهاد به.',
                    'en' => 'Refer to official documents and published issues, and check the text and its amendments before citing it.',
                ],
                'body' => [
                    'ar' => "تجمع المكتبة القانونية المراجع والأدلة والنشرات. استخدم العنوان أو اسم المؤلف أو موضوع المرجع للعثور على المادة التي تحتاج إليها.\n\nعند حفظ مرجع، سجّل عنوانه وتاريخه ورقمه إن وجد، لتتمكن من الرجوع إلى المصدر نفسه لاحقًا.",
                    'en' => "The legal library brings together references, guides, and bulletins. Search by title, author, or subject to find the material you need.\n\nWhen you save a reference, note its title, date, and number if available so you can return to the same source later.",
                ],
            ],
            'how-to-track-a-service-request' => [
                'image' => 'home-slide-ministry.webp',
                'title' => ['ar' => 'كيف تتابع طلب خدمة إلكترونية؟', 'en' => 'How do you track an electronic service request?'],
                'summary' => [
                    'ar' => 'احتفظ برقم الطلب واستخدم رابط المتابعة المرسل إلى بريدك للاطلاع على رد الوزارة.',
                    'en' => 'Keep your request number and use the link sent to your email to view the Ministry’s response.',
                ],
                'body' => [
                    'ar' => "بعد إرسال الطلب، احتفظ برقمه وافتح رابط المتابعة المرسل إلى البريد الإلكتروني الذي أدخلته في النموذج. من صفحة المتابعة يمكنك قراءة رد الوزارة وإضافة رسالة إلى الطلب.\n\nإذا انتهت صلاحية الرابط، افتح صفحة «متابعة الطلب» من دليل الخدمات الإلكترونية وأدخل رقم الطلب والبريد الإلكتروني نفسه لطلب رابط جديد.",
                    'en' => "After submitting your request, keep the request number and open the tracking link sent to the email address you entered. On the tracking page, you can read the Ministry’s response and add a message to your request.\n\nIf the link expires, open Track request from the electronic services directory and enter your request number and the same email address to request a new link.",
                ],
            ],
        ];
    }
}
