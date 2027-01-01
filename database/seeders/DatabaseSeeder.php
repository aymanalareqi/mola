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
        $this->call(AdminRoleSeeder::class);

        $includeDemoContent = app()->environment(['local', 'testing']);
        if ($includeDemoContent) {
            $this->call(AdminUserSeeder::class);
        }

        $this->call([
            ElectronicServiceSeeder::class,
            HomeIndicatorSeeder::class,
            SiteContactSeeder::class,
            AwarenessMessageSeeder::class,
            DecisionCategorySeeder::class,
        ]);

        if (! $includeDemoContent) {
            $this->call([
                AgreementCategorySeeder::class,
                TreatyCategorySeeder::class,
                PaymentMethodSeeder::class,
                SeoSeeder::class,
            ]);

            return;
        }

        $this->call([
            MinistryPagesSeeder::class,
            ConstitutionSeeder::class,
            LawExampleSeeder::class,
            RegulationExampleSeeder::class,
            AgreementExampleSeeder::class,
            TreatyExampleSeeder::class,
            DecisionExampleSeeder::class,
            HomeSlideSeeder::class,
            HomeQuickLinkSeeder::class,
            GazetteIssueSeeder::class,
            PublicationExampleSeeder::class,
            LegalLibraryExampleSeeder::class,
            NewsSeeder::class,
            EventExampleSeeder::class,
            MediaCenterExampleSeeder::class,
            SeoSeeder::class,
        ]);
    }
}
