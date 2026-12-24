<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Support\SiteSettings;
use Illuminate\Database\Seeder;

class SiteContactSeeder extends Seeder
{
    public function run(): void
    {
        $settings = SiteSettings::current();

        foreach ($settings->group('contact') as $key => $value) {
            if (filled($value)) {
                Setting::query()->firstOrCreate(['key' => $key], ['group' => 'contact', 'value' => $value]);
            }
        }

        $links = array_map(fn (array $link): string => $link['url'], $settings->socialLinks());

        if (app()->environment(['local', 'testing'])) {
            $links += [
                'facebook' => 'https://www.facebook.com/',
                'youtube' => 'https://www.youtube.com/',
                'instagram' => 'https://www.instagram.com/',
                'linkedin' => 'https://www.linkedin.com/',
                'whatsapp' => 'https://www.whatsapp.com/',
                'x' => 'https://x.com/',
                'telegram' => 'https://telegram.org/',
            ];
        }

        if ($links !== []) {
            Setting::query()->firstOrCreate(['key' => 'social_links'], ['group' => 'social', 'value' => $links]);
        }
    }
}
