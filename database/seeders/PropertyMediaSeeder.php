<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class PropertyMediaSeeder extends Seeder
{
    public function run(): void
    {
        $imagePath = database_path('seeders/assets/property-placeholder.svg');

        if (! is_file($imagePath)) {
            $this->command?->warn('Seed image not found; skipping Spatie media records.');
            return;
        }

        Property::whereIn('title', [
            'Maison démo à Gombe',
            'Appartement démo à louer',
            'Terrain démo non publié',
        ])->get()->each(function (Property $property) use ($imagePath): void {
            if ($property->getMedia('images')->isNotEmpty()) return;

            $property->addMedia($imagePath)
                ->preservingOriginal()
                ->usingName($property->title)
                ->toMediaCollection('images', 'public');
        });
    }
}