<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $email = config('b-realty.admin.email');
        $password = config('b-realty.admin.password');

        if ($email && $password) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => config('b-realty.admin.name'),
                    'password' => $password,
                    'role' => 'admin',
                    'status' => 'active',
                    'language' => 'fr',
                ],
            );
        }

        $this->call(BRealtyDemoSeeder::class);
    }
}