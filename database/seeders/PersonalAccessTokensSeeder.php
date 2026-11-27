<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class PersonalAccessTokensSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'client@test.com' => 'b-realty-insomnia-client',
            'agent@test.com' => 'b-realty-insomnia-agent',
        ] as $email => $name) {
            $user = User::where('email', $email)->firstOrFail();
            $user->tokens()->where('name', $name)->delete();
            $plainTextToken = $user->createToken($name)->plainTextToken;
            $this->command?->line(strtoupper(str_replace(['@', '.', '-'], '_', $email)).'_TOKEN='.$plainTextToken);
        }
    }
}
