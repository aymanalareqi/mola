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
        if (HomeSlide::query()->exists()) {
            return;
        }

        $filename = 'home-slide-legal-platform.png';
        $imagePath = Storage::disk('public')->putFileAs(
            'home-slides',
            new File(__DIR__.'/assets/'.$filename),
            $filename,
        );

        if ($imagePath === false) {
            throw new RuntimeException('Could not store the Figma homepage slide image.');
        }

        HomeSlide::query()->create([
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
            'action_url' => null,
            'image_path' => $imagePath,
            'sort_order' => 0,
            'is_active' => false,
        ]);
    }
}
