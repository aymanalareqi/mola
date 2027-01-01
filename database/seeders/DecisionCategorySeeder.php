<?php

namespace Database\Seeders;

use App\Enums\LegalCatalog;
use App\Models\LegislationCategory;
use Illuminate\Database\Seeder;

class DecisionCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['ar' => 'قرارات دولية', 'en' => 'International decisions'],
            ['ar' => 'قرارات إقليمية', 'en' => 'Regional decisions'],
        ] as $name) {
            LegislationCategory::firstOrCreate(['catalog' => LegalCatalog::Decisions->value, 'name->ar' => $name['ar']], ['name' => $name]);
        }
    }
}
