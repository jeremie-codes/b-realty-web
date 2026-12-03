<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\PropertyViewingRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertyViewingRequestsSeeder extends Seeder
{
    public function run(): void
    {
        $client = User::where('email', 'client@test.com')->firstOrFail();
        $property = Property::where('title', 'Maison démo à Gombe')->firstOrFail();

        PropertyViewingRequest::updateOrCreate(
            [
                'property_id' => $property->id,
                'client_id' => $client->id,
                'message' => 'Demande de visite de démonstration',
            ],
            [
                'agent_id' => $property->agent_id,
                'preferred_at' => now()->addDays(3)->setTime(10, 0),
                'status' => 'pending',
                'agent_response' => null,
            ],
        );
    }
}