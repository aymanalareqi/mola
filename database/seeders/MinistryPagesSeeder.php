<?php

namespace Database\Seeders;

use App\Enums\MinistryPage;
use App\Mason\Ministry\EmptyStateSection;
use App\Mason\MinistrySection;
use App\Models\ContentPage;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class MinistryPagesSeeder extends Seeder
{
    public function run(bool $structureOnly = false): void
    {
        if (! $structureOnly) {
            $this->call(MinistryOverviewSeeder::class);
        }

        $source = file_get_contents(__DIR__.'/assets/ministry-content.json');
        if ($source === false) {
            throw new RuntimeException('Could not read the Ministry page content.');
        }
        $pages = json_decode($source, true, flags: JSON_THROW_ON_ERROR);

        foreach (MinistryPage::cases() as $position => $page) {
            if ($page === MinistryPage::Overview || ($structureOnly && ! in_array($page, [MinistryPage::Organization, MinistryPage::Departments], true))) {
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
            $record = ContentPage::query()->firstOrCreate(['slug' => $page->value], [
                'title' => $content['title'],
                'summary' => ['ar' => 'تعرّف على وزارة الشؤون القانونية', 'en' => 'Learn about the Ministry of Legal Affairs'],
                'is_active' => true,
                'sort_order' => $position + 1,
                'content' => array_map(MinistrySection::block(...), $content['blocks']),
            ]);

            $blocks = $record->masonContent();
            $isPlaceholder = count($blocks) === 1
                && ($blocks[0]['attrs']['id'] ?? null) === EmptyStateSection::getId();

            if (in_array($page, [MinistryPage::Organization, MinistryPage::Departments], true)
                && ($blocks === [] || ($page === MinistryPage::Departments && $isPlaceholder))) {
                $record->update(['content' => array_map(MinistrySection::block(...), $content['blocks'])]);
            }
        }

        $this->seedPageIcons($structureOnly);
    }

    private function seedPageIcons(bool $structureOnly): void
    {
        $icons = [
            MinistryPage::Overview->value => 'info.svg',
            MinistryPage::Message->value => 'message.svg',
            MinistryPage::Biography->value => 'biography.svg',
            MinistryPage::Mandates->value => 'mandates.svg',
            MinistryPage::Organization->value => 'organization.svg',
            MinistryPage::Departments->value => 'departments.svg',
        ];

        foreach ($icons as $slug => $filename) {
            if ($structureOnly && ! in_array($slug, [MinistryPage::Organization->value, MinistryPage::Departments->value], true)) {
                continue;
            }

            $path = ContentPage::ICON_DIRECTORY.'/'.$filename;

            if (! Storage::exists($path) && Storage::putFileAs(
                ContentPage::ICON_DIRECTORY,
                new File(public_path('images/mola/site/ministry/'.$filename)),
                $filename,
                'public',
            ) === false) {
                throw new RuntimeException("Could not store the Ministry page icon [{$filename}].");
            }

            ContentPage::query()->where('slug', $slug)->whereNull('icon_path')->update(['icon_path' => $path]);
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
