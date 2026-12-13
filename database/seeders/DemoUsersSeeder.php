<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'email' => 'client@test.com',
                'name' => 'Client Démo',
                'phone' => '+243900000101',
                'phone2' => '+243900000102',
                'language' => 'fr',
                'role' => 'client',
                'password' => 'demo1234',
            ],
            [
                'email' => 'agent@test.com',
                'name' => 'Agent Démo',
                'phone' => '+243900000201',
                'phone2' => '+243900000202',
                'language' => 'en',
                'role' => 'agent',
                'password' => 'demo1234',
            ],
        ];

        foreach ($users as $attributes) {
            User::updateOrCreate(
                ['email' => $attributes['email']],
                [...$attributes, 'status' => 'active', 'document_type' => null, 'document_path' => null],
            );
        }
    }
}
