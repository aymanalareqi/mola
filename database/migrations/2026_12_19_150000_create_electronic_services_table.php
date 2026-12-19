<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $coverPath = 'electronic-services/notarization.webp';
        $disk = Storage::disk('uploads');

        if (! $disk->exists($coverPath)) {
            $cover = file_get_contents(public_path('images/mola/site/services/notarization.webp'));
            if ($cover === false || ! $disk->put($coverPath, $cover, 'public')) {
                throw new RuntimeException('Could not store the notarization service cover.');
            }
        }

        Schema::create('electronic_services', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 150)->unique();
            $table->json('title');
            $table->json('summary')->nullable();
            $table->json('description')->nullable();
            $table->string('icon_path')->nullable();
            $table->string('cover_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(false);
            $table->boolean('accepts_requests')->default(false);
            $table->json('request_fields')->nullable();
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });

        Schema::table('consultation_requests', function (Blueprint $table): void {
            $table->foreignId('electronic_service_id')->nullable()->constrained()->restrictOnDelete();
            $table->json('answers')->nullable();
        });

        $timestamp = now();
        DB::table('electronic_services')->insert([
            [
                'slug' => 'notarization',
                'title' => json_encode([
                    'ar' => 'خدمة التوثيق',
                    'en' => 'Notarization service',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'summary' => json_encode([
                    'ar' => 'تعرّف على خدمة توثيق المستندات والوثائق والمحررات القانونية.',
                    'en' => 'Learn about the service for notarizing legal documents and instruments.',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'description' => json_encode([
                    'ar' => 'تُعنى خدمة التوثيق بتوثيق المستندات والوثائق والمحررات القانونية وفقًا للتشريعات واللوائح والإجراءات المعتمدة، بما يسهم في تعزيز موثوقيتها وحفظ الحقوق والمصالح القانونية للأفراد والجهات الحكومية والمؤسسات.'."\n\n".'وتهدف الخدمة إلى تنظيم إجراءات التوثيق القانوني، والتحقق من استيفاء الوثائق للمتطلبات والشروط اللازمة، وضمان سلامة الإجراءات المتبعة، بما يعزز الثقة في المعاملات والوثائق القانونية ويحد من النزاعات المرتبطة بها.',
                    'en' => 'The notarization service covers legal documents and instruments under the applicable legislation, regulations, and procedures. It helps establish their reliability and protect the legal interests of individuals, public authorities, and institutions.'."\n\n".'The service organizes the notarization process and checks that documents meet the applicable requirements and conditions.',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'cover_path' => $coverPath,
                'accepts_requests' => false,
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'slug' => 'draft-law-review',
                'title' => json_encode([
                    'ar' => 'طلب مراجعة مشروع قانون',
                    'en' => 'Request a draft law review',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'summary' => json_encode([
                    'ar' => 'تعرّف على خدمة مراجعة مسودة مشروع قانون وصياغتها.',
                    'en' => 'Learn about the review of draft legislation and its wording.',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'description' => json_encode([
                    'ar' => 'تتناول المراجعة مسودة مشروع قانون محددة، بما يشمل أحكامها وصياغتها التشريعية. للاستفسار عن تقديم المشروع والوثائق المرافقة له، تواصل مع الوزارة.',
                    'en' => 'This service concerns the review of a specific draft law, including its provisions and legislative wording. Contact the Ministry for information on how to submit the draft and its supporting documents.',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'cover_path' => null,
                'accepts_requests' => false,
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'slug' => 'legal-document-notarization',
                'title' => json_encode([
                    'ar' => 'طلب توثيق مستند قانوني',
                    'en' => 'Request legal document notarization',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'summary' => json_encode([
                    'ar' => 'تعرّف على كيفية الاستفسار عن توثيق مستند قانوني محدد.',
                    'en' => 'Find out how to ask about notarizing a specific legal document.',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'description' => json_encode([
                    'ar' => 'تخص هذه الخدمة طلب توثيق مستند قانوني بعينه. للاستفسار عن إجراءات التقديم والوثائق المطلوبة بحسب نوع المستند، تواصل مع الوزارة.',
                    'en' => 'This service concerns a request to notarize a specific legal document. Contact the Ministry for the submission process and the requirements for your document type.',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'cover_path' => null,
                'accepts_requests' => false,
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'slug' => 'legal-consultation',
                'title' => json_encode([
                    'ar' => 'طلب استشارة قانونية',
                    'en' => 'Request a legal consultation',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'summary' => json_encode([
                    'ar' => 'أرسل استفسارك القانوني إلى الوزارة وبيّن الموضوع الذي تحتاج إلى استشارة بشأنه.',
                    'en' => 'Send the Ministry your legal question and describe the matter you need advice on.',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'description' => json_encode([
                    'ar' => 'اكتب بيانات التواصل وموضوع الاستشارة وتفاصيلها لإرسال الطلب إلى الوزارة.',
                    'en' => 'Enter your contact details, subject, and question to send a request to the Ministry.',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'cover_path' => null,
                'accepts_requests' => true,
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::table('consultation_requests', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('electronic_service_id');
            $table->dropColumn('answers');
        });

        Schema::dropIfExists('electronic_services');
    }
};
