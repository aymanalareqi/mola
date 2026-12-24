<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class HomeIndicatorSeeder extends Seeder
{
    public function run(): void
    {
        $disk = Storage::disk('uploads');
        $paths = [];
        foreach (['mandates', 'organization', 'legislation', 'sections'] as $name) {
            $path = "home-indicators/{$name}.svg";
            $paths[$name] = $path;
            $source = $name === 'legislation' ? 'ministry/scale.svg' : "home/{$name}.svg";
            if ($disk->missing($path)) {
                $contents = file_get_contents(public_path('images/mola/site/'.$source));
                if ($contents === false || ! $disk->put($path, $contents, 'public')) {
                    throw new RuntimeException("Unable to seed {$path}");
                }
            }
        }

        $setting = Setting::query()->firstOrNew(['key' => 'homepage_indicators'], [
            'group' => 'homepage',
            'value' => [
                ['icon' => 'mandates', 'value' => 26, 'label' => ['ar' => 'مهمة واختصاصًا', 'en' => 'Mandates and responsibilities']],
                ['icon' => 'organization', 'value' => 5, 'label' => ['ar' => 'مجموعات تنظيمية', 'en' => 'Organizational groups']],
                ['icon' => 'legislation', 'value' => 4, 'label' => ['ar' => 'تصنيفات للتشريعات', 'en' => 'Legislation categories']],
                ['icon' => 'sections', 'value' => 9, 'label' => ['ar' => 'أقسام رئيسية', 'en' => 'Main sections']],
            ],
        ]);

        $indicators = $setting->value;
        if (is_array($indicators)) {
            foreach ($indicators as $index => $indicator) {
                $icon = is_array($indicator) ? ($indicator['icon'] ?? null) : null;
                if (is_string($icon) && isset($paths[$icon])) {
                    $indicators[$index]['icon'] = $paths[$icon];
                }
            }

            $setting->value = $indicators;
        }
        $setting->save();
    }
}
