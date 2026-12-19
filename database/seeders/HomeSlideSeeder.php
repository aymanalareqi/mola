<?php

namespace Database\Seeders;

use App\Models\HomeSlide;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class HomeSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            'home-slide-legal-platform.webp' => [
                'title' => [
                    'ar' => 'نحو بيئة قانونية أكثر وضوحًا ووصولٍ أسهل',
                    'en' => 'Toward a clearer, more accessible legal environment',
                ],
                'summary' => [
                    'ar' => 'منصة رسمية للتشريعات والخدمات القانونية والجريدة الرسمية، تعزز الوصول إلى المعرفة القانونية ومصادرها المعتمدة.',
                    'en' => 'An official platform for legislation, legal services, and the Official Gazette, improving access to legal information and its authoritative sources.',
                ],
                'action_label' => [
                    'ar' => 'الدستور اليمني',
                    'en' => 'Yemeni Constitution',
                ],
                'action_url' => route('legislation.index', absolute: false),
                'sort_order' => 0,
            ],
            'home-slide-ministry.webp' => [
                'title' => [
                    'ar' => 'تعرّف على أعمال الوزارة',
                    'en' => 'Learn about the ministry’s work',
                ],
                'summary' => [
                    'ar' => 'تعرّف على اختصاصات وزارة الشؤون القانونية ودورها في الشؤون القانونية والتشريعية.',
                    'en' => 'Learn about the Ministry of Legal Affairs and its responsibilities in legal and legislative affairs.',
                ],
                'sort_order' => 1,
            ],
            'home-slide-legal-library.webp' => [
                'title' => [
                    'ar' => 'استكشف المكتبة القانونية',
                    'en' => 'Explore the legal library',
                ],
                'summary' => [
                    'ar' => 'تصفّح المراجع القانونية والأدلة والنشرات في مكان واحد.',
                    'en' => 'Browse legal references, guides, and publications in one place.',
                ],
                'sort_order' => 2,
            ],
        ];

        foreach ($slides as $filename => $slide) {
            $path = 'home-slides/'.$filename;

            // Keep editor changes to existing samples, including replacement images.
            if (HomeSlide::query()->where('image_path', $path)
                ->orWhere('title->ar', $slide['title']['ar'])
                ->orWhere('title->en', $slide['title']['en'])
                ->exists()) {
                continue;
            }

            $imagePath = Storage::putFileAs('home-slides', new File(__DIR__.'/assets/'.$filename), $filename);

            if ($imagePath === false) {
                throw new RuntimeException("Could not store the homepage slide image [{$filename}].");
            }

            HomeSlide::query()->create([
                ...$slide,
                'image_path' => $imagePath,
                'is_active' => true,
            ]);
        }
    }
}
