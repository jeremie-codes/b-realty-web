<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class PropertyFeaturesSeeder extends Seeder
{
    public function run(): void
    {
        $featuresByTitle = [
            'Maison démo à Gombe' => ['bedrooms' => 4, 'bathrooms' => 3, 'area' => 240, 'lot_size' => 450, 'year_built' => 2020, 'parking_spaces' => 2, 'equipements' => ['garden', 'security', 'water_tank']],
            'Appartement démo à louer' => ['bedrooms' => 2, 'bathrooms' => 2, 'area' => 95, 'lot_size' => null, 'year_built' => 2018, 'parking_spaces' => 1, 'equipements' => ['balcony', 'security']],
            'Terrain démo non publié' => ['bedrooms' => null, 'bathrooms' => null, 'area' => null, 'lot_size' => 600, 'year_built' => null, 'parking_spaces' => null, 'equipements' => []],
        ];

        foreach ($featuresByTitle as $title => $features) {
            $property = Property::where('title', $title)->firstOrFail();
            $property->features()->updateOrCreate([], $features);
        }
    }
}