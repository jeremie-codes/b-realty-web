<?php

namespace Tests\Feature;

use App\Models\Partner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartnerDirectoriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_provider_website_is_displayed_as_an_external_button(): void
    {
        Partner::query()->create([
            'type' => 'service_provider',
            'name' => 'Prestataire avec site',
            'website' => 'https://example.com',
            'published' => true,
        ]);

        $this->get(route('services.index', ['locale' => 'fr']))
            ->assertOk()
            ->assertSee('href="https://example.com"', false)
            ->assertSee('target="_blank" rel="noopener noreferrer"', false)
            ->assertSee('Site web')
            ->assertDontSee('Coordonnées indisponibles');
    }

    public function test_service_provider_without_a_website_has_no_website_button(): void
    {
        Partner::query()->create([
            'type' => 'service_provider',
            'name' => 'Prestataire sans site',
            'published' => true,
        ]);

        $this->get(route('services.index', ['locale' => 'fr']))
            ->assertOk()
            ->assertDontSee('Site web')
            ->assertSee('Coordonnées indisponibles');
    }

    public function test_verified_partners_display_a_certification_icon(): void
    {
        Partner::query()->create([
            'type' => 'partner',
            'name' => 'Partenaire certifié',
            'verified' => true,
            'published' => true,
        ]);

        $this->get(route('partners.index', ['locale' => 'fr']))
            ->assertOk()
            ->assertSee('br-verification-icon', false)
            ->assertSee('Vérifié');
    }
}
