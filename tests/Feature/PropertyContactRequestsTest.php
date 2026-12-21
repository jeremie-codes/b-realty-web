<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyContactRequestsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_send_an_information_request_for_a_published_property(): void
    {
        $property = Property::query()->create([
            'owner_id' => User::factory()->create()->id,
            'title' => 'Information request property',
            'description' => 'A published property.',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 100000,
            'city' => 'Kinshasa',
            'published' => true,
            'verified' => true,
            'title_status' => 'verified',
            'property_condition' => 'Excellent',
            'floors' => 2,
            'heating' => 'None',
            'air_conditioning' => 'Split AC',
            'flooring' => 'Marble',
            'interior_details' => 'Fully equipped kitchen.',
            'roof_type' => 'Concrete slab',
            'exterior_details' => 'Fenced garden.',
            'water_source' => 'Mixed',
            'hoa_fee' => 150,
            'appliances' => ['Refrigerator', 'Stove'],
            'ownership_clarity' => 'Title registered at the land registry.',
        ]);
        $property->features()->create([
            'year_built' => 2019,
            'lot_size' => 800,
            'parking_spaces' => 3,
            'equipements' => ['Pool', 'Garden'],
        ]);
        $detailUrl = route('properties.show', ['locale' => 'fr', 'property' => $property]);

        $this->get($detailUrl)
            ->assertOk()
            ->assertSee('realty-property.css?v=', false)
            ->assertSee('Pas d’image')
            ->assertSee('class="rd-badge-icon"', false)
            ->assertSee('class="rd-tile-icon"', false)
            ->assertSee('class="rd-block rd-feature-section rd-construction"', false)
            ->assertSeeInOrder([
                'class="rd-tiles"',
                'class="rd-block rd-description"',
                'class="rd-block rd-feature-section rd-construction"',
            ], false)
            ->assertSee('Demander des informations')
            ->assertSee('name="contact_email"', false)
            ->assertSee('Construction &amp; terrain', false)
            ->assertSee('Intérieur')
            ->assertSee('Extérieur')
            ->assertSee('Services &amp; utilités', false)
            ->assertSee('Appareils inclus')
            ->assertSee('Statut des documents')
            ->assertSee('Split AC');

        $this->from($detailUrl)
            ->post(route('properties.contacts.store', ['locale' => 'fr', 'property' => $property]), [
                'contact_name' => 'Jean Mukendi',
                'contact_email' => 'jean@example.com',
                'contact_phone' => '+243 900 000 000',
                'contact_message' => 'Je souhaite en savoir plus sur ce bien.',
            ])
            ->assertRedirect($detailUrl)
            ->assertSessionHas('status', 'Demande d’information envoyée.');

        $this->assertDatabaseHas('contacts', [
            'property_id' => $property->id,
            'name' => 'Jean Mukendi',
            'email' => 'jean@example.com',
            'phone' => '+243 900 000 000',
            'message' => 'Je souhaite en savoir plus sur ce bien.',
            'status' => 'pending',
        ]);
        $this->assertSame(1, Contact::count());
    }

    public function test_information_request_requires_valid_contact_details(): void
    {
        $property = Property::query()->create([
            'owner_id' => User::factory()->create()->id,
            'title' => 'Information request property',
            'description' => 'A published property.',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 100000,
            'city' => 'Kinshasa',
            'published' => true,
        ]);

        $this->post(route('properties.contacts.store', ['locale' => 'fr', 'property' => $property]), [
            'contact_name' => '',
            'contact_email' => 'not-an-email',
            'contact_phone' => '',
            'contact_message' => '',
        ])->assertSessionHasErrors(['contact_name', 'contact_email', 'contact_phone', 'contact_message']);

        $this->assertSame(0, Contact::count());
    }
}
