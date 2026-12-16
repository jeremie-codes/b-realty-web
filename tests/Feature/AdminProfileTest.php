<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_their_french_profile_with_grouped_sections(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'language' => 'en',
        ]);

        App::setLocale('en');

        $this->actingAs($admin)
            ->get('/admin/profile')
            ->assertOk()
            ->assertSee('Mon profil')
            ->assertSee('Informations personnelles')
            ->assertSee('Téléphone')
            ->assertSee('Sécurité du compte')
            ->assertDontSee('Preferred language');
    }
}
