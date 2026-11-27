<?php

namespace Database\Seeders;

use App\Models\FinancialInstitution;
use Illuminate\Database\Seeder;

class FinancialInstitutionsSeeder extends Seeder
{
    public function run(): void
    {
        $institutions = [
            [
                'name' => 'Institution de financement démo',
                'description' => 'Institution fictive pour tester la liste et les demandes de financement.',
                'phone' => '+243900002001',
                'email' => 'financement.demo@b-realty.test',
                'website' => 'https://finance.demo.test',
                'city' => 'Kinshasa',
                'country_code' => 'CD',
                'active' => true,
            ],
            [
                'name' => 'Institution inactive démo',
                'description' => 'Enregistrement fictif inactif pour tester le filtrage.',
                'phone' => '+243900002002',
                'email' => 'inactive.demo@b-realty.test',
                'website' => null,
                'city' => 'Lubumbashi',
                'country_code' => 'CD',
                'active' => false,
            ],
        ];

        foreach ($institutions as $data) {
            FinancialInstitution::updateOrCreate(['name' => $data['name']], $data);
        }
    }
}