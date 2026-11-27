<?php

namespace Database\Seeders;

use App\Models\Favorite;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;

class FavoritesSeeder extends Seeder
{
    public function run(): void
    {
        $client = User::where('email', 'client@test.com')->firstOrFail();
        $property = Property::where('title', 'Maison démo à Gombe')->firstOrFail();

        Favorite::firstOrCreate(['user_id' => $client->id, 'property_id' => $property->id]);
    }
}
