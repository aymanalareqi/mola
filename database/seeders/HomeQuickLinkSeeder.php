<?php

namespace Database\Seeders;

use App\Models\HomeQuickLink;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class HomeQuickLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            1 => [
                'file' => 'services.svg',
                'route' => 'services.index',
                'title' => ['ar' => 'دليل الخدمات', 'en' => 'Services guide'],
                'description' => [
                    'ar' => 'تعرّف على الخدمات القانونية وإجراءات الاستفادة منها',
                    'en' => 'Explore legal services and find out how to access them.',
                ],
            ],
            2 => [
                'file' => 'legislation.svg',
                'route' => 'legislation.laws.index',
                'title' => ['ar' => 'دليل التشريعات', 'en' => 'Legislation guide'],
                'description' => [
                    'ar' => 'الدستور والقوانين النافذة واللوائح',
                    'en' => 'The Constitution, laws in force, and regulations.',
                ],
            ],
            3 => [
                'file' => 'gazette.svg',
                'route' => 'gazette.index',
                'title' => ['ar' => 'الجريدة الرسمية', 'en' => 'Official Gazette'],
                'description' => [
                    'ar' => 'الأعداد المنشورة والبحث والفهرسة والتفاصيل',
                    'en' => 'Browse, search, and index published issues and view their details.',
                ],
            ],
            4 => [
                'file' => 'library.svg',
                'route' => 'legal-library.index',
                'title' => ['ar' => 'المكتبة القانونية', 'en' => 'Legal library'],
                'description' => [
                    'ar' => 'كتب ومراجع قانونية ومواد متاحة للاطلاع',
                    'en' => 'Browse legal books, references, and other reading materials.',
                ],
            ],
        ];

        foreach ($links as $id => ['file' => $filename, 'route' => $route, 'title' => $title, 'description' => $description]) {
            if (HomeQuickLink::query()->whereKey($id)->exists()) {
                continue;
            }

            $source = $filename === 'legislation.svg'
                ? public_path('images/mola/site/ministry/scale.svg')
                : __DIR__.'/assets/home-quick-links/'.$filename;

            $iconPath = Storage::putFileAs(
                'home-quick-links',
                new File($source),
                $filename,
                'public',
            );

            if ($iconPath === false) {
                throw new RuntimeException("Could not store the Quick Access icon [{$filename}].");
            }

            HomeQuickLink::query()->firstOrCreate(
                ['id' => $id],
                [
                    'title' => $title,
                    'description' => $description,
                    'icon_path' => $iconPath,
                    'target_url' => route($route, absolute: false),
                    'published' => true,
                    'sort_order' => $id - 1,
                ],
            );
        }
    }
}
