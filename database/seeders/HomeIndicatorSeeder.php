<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class HomeIndicatorSeeder extends Seeder
{
    public function run(): void
    {
        Setting::query()->firstOrCreate(['key' => 'homepage_indicators'], [
            'group' => 'homepage',
            'value' => [
                ['icon' => 'mandates', 'value' => 26, 'label' => ['ar' => 'مهمة واختصاصًا', 'en' => 'Mandates and responsibilities']],
                ['icon' => 'organization', 'value' => 5, 'label' => ['ar' => 'مجموعات تنظيمية', 'en' => 'Organizational groups']],
                ['icon' => 'legislation', 'value' => 4, 'label' => ['ar' => 'تصنيفات للتشريعات', 'en' => 'Legislation categories']],
                ['icon' => 'sections', 'value' => 9, 'label' => ['ar' => 'أقسام رئيسية', 'en' => 'Main sections']],
            ],
        ]);
    }
}
