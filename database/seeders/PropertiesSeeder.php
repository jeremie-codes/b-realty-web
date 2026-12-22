<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertiesSeeder extends Seeder
{
    public function run(): void
    {
        $client = User::where('email', 'client@test.com')->firstOrFail();
        $agent = User::where('email', 'agent@test.com')->firstOrFail();

        $rows = [
            [
                'owner_id' => $client->id,
                'agent_id' => $agent->id,
                'title' => 'Maison démo à Gombe',
                'description' => 'Maison fictive pour vérifier la consultation, les filtres, les favoris et le financement.',
                'type' => 'house',
                'listing_type' => 'sale',
                'price' => 185000,
                'currency' => 'USD',
                'address' => 'Avenue de la Démo',
                'city' => 'Kinshasa',
                'neighborhood' => 'Gombe',
                'latitude' => -4.305,
                'longitude' => 15.307,
                'title_status' => 'verified',
                'property_condition' => 'Excellent',
                'floors' => 2,
                'agent_name' => 'Agent Démo',
                'agent_phone' => '+243900000201',
                'appliances' => ['refrigerator', 'air_conditioner'],
                'ownership_clarity' => 'Titre vérifié par B-Realty.',
                'appliances' => ['refrigerator', 'stove', 'dishwasher'],
                'is_premium' => true,
                'verified' => true,
                'published' => true,
            ],
            [
                'owner_id' => $agent->id,
                'agent_id' => $agent->id,
                'title' => 'Appartement démo à louer',
                'description' => 'Appartement fictif publié pour tester le filtre vente/location.',
                'type' => 'apartment',
                'listing_type' => 'rent',
                'price' => 1200,
                'currency' => 'USD',
                'address' => 'Boulevard de la Démo',
                'city' => 'Kinshasa',
                'neighborhood' => 'Ngaliema',
                'latitude' => -4.325,
                'longitude' => 15.275,
                'title_status' => 'pending_review',
                'property_condition' => 'Good',
                'floors' => 5,
                'agent_name' => 'Agent Démo',
                'agent_phone' => '+243900000201',
                'verified' => false,
                'published' => true,
            ],
            [
                'owner_id' => $client->id,
                'agent_id' => $agent->id,
                'title' => 'Terrain démo non publié',
                'description' => 'Annonce fictive non publiée pour vérifier qu’elle reste absente de la liste publique.',
                'type' => 'land',
                'listing_type' => 'sale',
                'price' => 45000,
                'currency' => 'USD',
                'address' => null,
                'city' => 'Kinshasa',
                'neighborhood' => 'Mont-Ngafula',
                'latitude' => null,
                'longitude' => null,
                'title_status' => 'under_review',
                'verified' => false,
                'published' => false,
            ],
        ];

        foreach ($rows as $row) {
            Property::updateOrCreate(
                ['owner_id' => $row['owner_id'], 'title' => $row['title']],
                $row,
            );
        }
    }
}
