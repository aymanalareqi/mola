<?php

namespace Database\Seeders;

use App\Enums\LegalCatalog;
use App\Models\LegislationCategory;
use Illuminate\Database\Seeder;

class TreatyCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['ar' => 'معاهدات دولية', 'en' => 'International treaties'],
            ['ar' => 'معاهدات إقليمية', 'en' => 'Regional treaties'],
            ['ar' => 'معاهدات ثنائية', 'en' => 'Bilateral treaties'],
            ['ar' => 'قرارات اليمن للآليات الدولية', 'en' => 'Yemen’s decisions for international mechanisms'],
        ] as $name) {
            LegislationCategory::firstOrCreate(['catalog' => LegalCatalog::Treaties->value, 'name->ar' => $name['ar']], ['name' => $name]);
        }
    }
}
