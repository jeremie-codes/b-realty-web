<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnersSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            [
                'type' => 'partner',
                'name' => 'Agence immobilière démo',
                'description' => 'Profil de démonstration pour tester l’annuaire de partenaires.',
                'phone' => '+243900001001',
                'email' => 'agence.demo@b-realty.test',
                'city' => 'Kinshasa',
                'specialties' => ['Vente', 'Location'],
                'verified' => true,
                'published' => true,
            ],
            [
                'type' => 'service_provider',
                'name' => 'Cabinet juridique démo',
                'description' => 'Profil fictif de prestataire de services pour les tests.',
                'phone' => '+243900001002',
                'email' => 'juridique.demo@b-realty.test',
                'city' => 'Kinshasa',
                'specialties' => ['Notariat', 'Vérification des titres'],
                'verified' => false,
                'published' => true,
            ],
            [
                'type' => 'service_provider',
                'name' => 'Expert immobilier démo',
                'description' => 'Profil fictif non publié pour vérifier le filtrage public.',
                'phone' => '+243900001003',
                'email' => 'expert.demo@b-realty.test',
                'city' => 'Lubumbashi',
                'specialties' => ['Estimation'],
                'verified' => false,
                'published' => false,
            ],
        ];

        foreach ($partners as $data) {
            Partner::updateOrCreate(['type' => $data['type'], 'name' => $data['name']], $data);
        }
    }
}