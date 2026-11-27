<?php

namespace Database\Seeders;

use App\Models\FinancialInstitution;
use App\Models\FinancingApplication;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;

class FinancingApplicationsSeeder extends Seeder
{
    public function run(): void
    {
        $client = User::where('email', 'client@test.com')->firstOrFail();
        $property = Property::where('title', 'Maison démo à Gombe')->firstOrFail();
        $institution = FinancialInstitution::where('name', 'Institution de financement démo')->firstOrFail();

        FinancingApplication::firstOrCreate(
            ['user_id' => $client->id, 'property_id' => $property->id, 'requested_amount' => 150000],
            [
                'financial_institution_id' => $institution->id,
                'currency' => 'USD',
                'monthly_income' => 6500,
                'down_payment' => 35000,
                'term_years' => 20,
                'message' => 'Demande fictive destinée aux essais Insomnia.',
                'status' => 'pending',
            ],
        );
    }
}
