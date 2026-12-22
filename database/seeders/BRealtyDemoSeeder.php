<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BRealtyDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('B-Realty demo data skipped: APP_ENV must be local or testing.');
            return;
        }

        $this->call([
            DemoUsersSeeder::class,
            PartnersSeeder::class,
            PropertiesSeeder::class,
            PropertyFeaturesSeeder::class,
            PropertyPointsOfInterestSeeder::class,
            PropertyMediaSeeder::class,
            FavoritesSeeder::class,
            PropertyViewingRequestsSeeder::class,
            FinancingApplicationsSeeder::class,
            PersonalAccessTokensSeeder::class,
        ]);
    }
}