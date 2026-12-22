<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\PropertyPointOfInterest;
use Illuminate\Database\Seeder;

class PropertyPointsOfInterestSeeder extends Seeder
{
    public function run(): void
    {
        $property = Property::where('title', 'Maison démo à Gombe')->first();

        if (! $property) {
            return;
        }

        PropertyPointOfInterest::updateOrCreate(
            [
                'property_id' => $property->id,
                'name' => 'École internationale de Gombe',
                'category' => 'school',
            ],
            ['distance_km' => 1.2],
        );
    }
}
