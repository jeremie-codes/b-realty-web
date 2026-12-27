<?php

namespace Tests\Feature;

use App\Filament\Resources\ContactResource;
use App\Filament\Resources\AgentRepresentationRequestResource;
use App\Filament\Resources\FavoriteResource;
use App\Filament\Resources\FinancingApplicationResource;
use App\Filament\Resources\PartnerResource;
use App\Filament\Resources\PropertyResource;
use App\Filament\Resources\PropertyViewingRequestResource;
use App\Filament\Resources\UserResource;
use App\Models\FinancingApplication;
use App\Models\Property;
use App\Models\PropertyViewingRequest;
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
            ContactResource::class,
            AgentRepresentationRequestResource::class,
            PropertyResource::class,
            PartnerResource::class,
            FavoriteResource::class,
            FinancingApplicationResource::class,
            PropertyViewingRequestResource::class,
        ] as $resource) {
            $this->get($resource::getUrl('index', panel: 'admin'))->assertOk();
        }

        $this->assertSame('fr', App::getLocale());
    }

    public function test_property_features_are_managed_from_the_property_edit_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);
        $property = Property::query()->create([
            'owner_id' => $admin->id,
            'title' => 'Maison de test',
            'description' => 'Description du bien',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 100000,
            'currency' => 'USD',
            'city' => 'Kinshasa',
        ]);

        $response = $this->actingAs($admin)
            ->get(PropertyResource::getUrl('edit', ['record' => $property], panel: 'admin'))
            ->assertOk();

        $this->assertStringContainsString('FeaturesRelationManager', $response->getContent());
    }

    public function test_admin_dashboard_displays_real_estate_overview_stats(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);
        $agent = User::factory()->create([
            'role' => 'agent',
            'status' => 'active',
        ]);
        $property = Property::query()->create([
            'owner_id' => $admin->id,
            'agent_id' => $agent->id,
            'title' => 'Maison publiée',
            'description' => 'Description du bien',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 100000,
            'currency' => 'USD',
            'city' => 'Kinshasa',
            'published' => true,
        ]);
        PropertyViewingRequest::query()->create([
            'property_id' => $property->id,
            'client_id' => $admin->id,
            'agent_id' => $agent->id,
            'preferred_at' => now(),
            'status' => 'pending',
        ]);
        FinancingApplication::query()->create([
            'user_id' => $admin->id,
            'property_id' => $property->id,
            'requested_amount' => 50000,
            'currency' => 'USD',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Vue d’ensemble')
            ->assertSee('Biens immobiliers')
            ->assertSee('Annonces publiées')
            ->assertSee('Visites en attente')
            ->assertSee('Financements en attente');
    }
}
