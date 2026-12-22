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

    public function test_agent_can_list_and_view_only_their_own_viewing_requests(): void
    {
        $agent = User::factory()->create(['role' => 'agent', 'phone' => '+243800000001']);
        $otherAgent = User::factory()->create(['role' => 'agent']);
        $client = User::factory()->create(['phone' => '+243800000002']);
        $property = Property::create([
            'owner_id' => $agent->id,
            'agent_id' => $agent->id,
            'title' => 'Agent request property',
            'description' => 'A property assigned to the agent.',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 100000,
            'city' => 'Kinshasa',
            'published' => true,
        ]);
        $request = PropertyViewingRequest::create([
            'property_id' => $property->id,
            'client_id' => $client->id,
            'agent_id' => $agent->id,
            'preferred_at' => now()->addDay(),
            'message' => 'I would like to visit this property.',
            'status' => 'pending',
        ]);

        $this->actingAs($agent)
            ->get(route('account.viewing-requests.index', ['locale' => 'en']))
            ->assertOk()
            ->assertSee('Agent request property')
            ->assertSee('+243800000002');

        $this->actingAs($agent)
            ->get(route('account.viewing-requests.index', ['locale' => 'fr']))
            ->assertOk()
            ->assertSee('En attente')
            ->assertSee('ra-status is-pending', false);

        $this->actingAs($agent)
            ->get(route('account.viewing-requests.show', ['locale' => 'en', 'viewingRequest' => $request]))
            ->assertOk()
            ->assertSee('+243800000002');

        $otherProperty = Property::create([
            'owner_id' => $otherAgent->id,
            'agent_id' => $otherAgent->id,
            'title' => 'Other agent property',
            'description' => 'Another agent property.',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 90000,
            'city' => 'Goma',
            'published' => true,
        ]);
        $otherRequest = PropertyViewingRequest::create([
            'property_id' => $otherProperty->id,
            'client_id' => $client->id,
            'agent_id' => $otherAgent->id,
            'preferred_at' => now()->addDay(),
            'status' => 'pending',
        ]);

        $this->actingAs($agent)
            ->get(route('account.viewing-requests.show', ['locale' => 'en', 'viewingRequest' => $otherRequest]))
            ->assertNotFound();
    }
}
