<?php

namespace Database\Seeders;

use App\Enums\MinistryPage;
use App\Mason\MinistrySection;
use App\Models\ContentPage;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class MinistryPagesSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(MinistryOverviewSeeder::class);

        $source = file_get_contents(__DIR__.'/assets/ministry-content.json');
        if ($source === false) {
            throw new RuntimeException('Could not read the Ministry page content.');
        }
        $pages = json_decode($source, true, flags: JSON_THROW_ON_ERROR);

        foreach (MinistryPage::cases() as $page) {
            if ($page === MinistryPage::Overview) {
                continue;
            }

            match ($page) {
                MinistryPage::Message => $this->storeImages(['minister.webp' => 'ministry/minister.webp']),
                MinistryPage::Biography => $this->storeImages([
                    'meeting-table.webp' => 'ministry/meeting-table.webp',
                    'meeting.webp' => 'news/legal-forum.webp',
                    'meeting-council.webp' => 'ministry/meeting-council.webp',
                ]),
                default => null,
            };

            $content = $pages[$page->name];
            ContentPage::query()->firstOrCreate(['slug' => $page->value], [
                'title' => $content['title'],
                'summary' => ['ar' => 'تعرّف على وزارة الشؤون القانونية', 'en' => 'Learn about the Ministry of Legal Affairs'],
                'is_active' => true,
                'content' => array_map(MinistrySection::block(...), $content['blocks']),
            ]);
        }
    }

    /** @param array<string, string> $images */
    private function storeImages(array $images): void
    {
        foreach ($images as $name => $source) {
            $path = 'content-pages/ministry/'.$name;

            if (! Storage::exists($path) && Storage::putFileAs(
                'content-pages/ministry', new File(__DIR__.'/assets/'.$source), $name, 'public',
            ) === false) {
                throw new RuntimeException("Could not store the Ministry image [{$name}].");
            }
        }
    }
}
