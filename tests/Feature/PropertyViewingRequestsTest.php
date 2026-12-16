<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\PropertyViewingRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyViewingRequestsTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_request_a_viewing_from_the_property_detail_page(): void
    {
        $client = User::factory()->create();
        $agent = User::factory()->create(['role' => 'agent']);
        $property = Property::create([
            'owner_id' => $agent->id,
            'agent_id' => $agent->id,
            'title' => 'Viewing request property',
            'description' => 'A published property.',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 100000,
            'city' => 'Paris',
            'published' => true,
        ]);
        $detailUrl = route('properties.show', ['locale' => 'en', 'property' => $property]);

        $this->actingAs($client)
            ->get($detailUrl)
            ->assertOk()
            ->assertSee('Request a viewing')
            ->assertSee('name="preferred_at"', false);

        $this->actingAs($client)
            ->from($detailUrl)
            ->post(route('properties.viewing-requests.store', ['locale' => 'en', 'property' => $property]), [
                'preferred_at' => now()->addDay()->format('Y-m-d H:i:s'),
                'message' => 'Please contact me before the visit.',
            ])
            ->assertRedirect($detailUrl)
            ->assertSessionHas('status', 'Viewing request sent.');

        $this->assertDatabaseHas('property_viewing_requests', [
            'property_id' => $property->id,
            'client_id' => $client->id,
            'agent_id' => $agent->id,
            'message' => 'Please contact me before the visit.',
            'status' => 'pending',
        ]);
    }

    public function test_viewing_request_button_is_only_on_the_detail_page_and_requires_a_client_account(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $client = User::factory()->create();
        $property = Property::create([
            'owner_id' => $agent->id,
            'agent_id' => $agent->id,
            'title' => 'Viewing request property',
            'description' => 'A published property.',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 100000,
            'city' => 'Paris',
            'published' => true,
        ]);
        $detailUrl = route('properties.show', ['locale' => 'en', 'property' => $property]);
        $listingUrl = route('properties.index', ['locale' => 'en']);
        $requestUrl = route('properties.viewing-requests.store', ['locale' => 'en', 'property' => $property]);

        $this->get($listingUrl)
            ->assertOk()
            ->assertDontSee('Request a viewing');
        $this->actingAs($agent)
            ->get($detailUrl)
            ->assertOk()
            ->assertDontSee('name="preferred_at"', false);
        $this->actingAs($agent)->post($requestUrl, [
            'preferred_at' => now()->addDay()->format('Y-m-d H:i:s'),
        ])->assertForbidden();

        $this->actingAs($client)->post($requestUrl, [
            'preferred_at' => now()->subDay()->format('Y-m-d H:i:s'),
        ])->assertSessionHasErrors('preferred_at');

        $this->assertSame(0, PropertyViewingRequest::count());
    }
}
