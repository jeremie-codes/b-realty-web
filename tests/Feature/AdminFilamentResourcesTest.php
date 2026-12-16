<?php

namespace Tests\Feature;

use App\Filament\Resources\FavoriteResource;
use App\Filament\Resources\FinancingApplicationResource;
use App\Filament\Resources\PartnerResource;
use App\Filament\Resources\PropertyFeatureResource;
use App\Filament\Resources\PropertyResource;
use App\Filament\Resources\PropertyViewingRequestResource;
use App\Filament\Resources\UserResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

class AdminFilamentResourcesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_panel_is_french_and_every_application_model_has_an_admin_resource(): void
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
            ->assertSee('Sécurité du compte')
            ->assertDontSee('Preferred language');

        foreach ([
            UserResource::class,
            PropertyResource::class,
            PropertyFeatureResource::class,
            PartnerResource::class,
            FavoriteResource::class,
            FinancingApplicationResource::class,
            PropertyViewingRequestResource::class,
        ] as $resource) {
            $this->get($resource::getUrl('index', panel: 'admin'))->assertOk();
        }

        $this->assertSame('fr', App::getLocale());
    }
}
