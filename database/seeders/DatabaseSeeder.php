<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminRoleSeeder::class,
            AgreementCategorySeeder::class,
            TreatyCategorySeeder::class,
            ElectronicServiceSeeder::class,
            HomeIndicatorSeeder::class,
            AwarenessMessageSeeder::class,
            app()->environment('local') ? GazetteIssueSeeder::class : PaymentMethodSeeder::class,
        ]);
    }
}
