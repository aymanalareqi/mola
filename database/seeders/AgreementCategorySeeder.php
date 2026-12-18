<?php

namespace Database\Seeders;

use App\Models\AgreementCategory;
use Illuminate\Database\Seeder;

class AgreementCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['ar' => 'اتفاقيات دولية', 'en' => 'International agreements'],
            ['ar' => 'اتفاقيات إقليمية', 'en' => 'Regional agreements'],
            ['ar' => 'اتفاقيات ثنائية', 'en' => 'Bilateral agreements'],
            ['ar' => 'قرارات اليمن للآليات الدولية', 'en' => 'Yemen’s decisions for international mechanisms'],
        ] as $name) {
            AgreementCategory::firstOrCreate(['name->ar' => $name['ar']], ['name' => $name]);
        }
    }
}
