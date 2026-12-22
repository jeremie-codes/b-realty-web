<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccountPropertiesTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_can_create_edit_filter_and_unpublish_owned_properties(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $anotherAgent = User::factory()->create(['role' => 'agent']);
        $developer = Partner::create(['type' => 'partner', 'name' => 'Build RDC']);
        $property = $agent->assignedProperties()->create([
            'owner_id' => $agent->id,
            'title' => 'Published apartment',
            'description' => 'A property already listed.',
            'type' => 'apartment',
            'listing_type' => 'rent',
            'price' => 750,
            'city' => 'Kinshasa',
            'published' => true,
        ]);
        $otherProperty = $anotherAgent->assignedProperties()->create([
            'owner_id' => $anotherAgent->id,
            'title' => 'Another agent property',
            'description' => 'This listing belongs to a different agent.',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 100000,
            'city' => 'Goma',
            'published' => true,
        ]);
        $listUrl = route('account.properties.index', ['locale' => 'en']);

        $this->actingAs($agent)
            ->get($listUrl)
            ->assertOk()
            ->assertSee('Published apartment')
            ->assertDontSee('Another agent property');

        $this->get(route('account.properties.create', ['locale' => 'en']))
            ->assertOk()
            ->assertSee('name="title"', false)
            ->assertSee('name="images[]"', false)
            ->assertSee('<select id="city" name="city"', false)
            ->assertSee('value="Zongo"', false)
            ->assertSee('value="furnished_apartment"', false)
            ->assertSee('id="latitude"', false)
            ->assertSee('id="longitude"', false)
            ->assertSee('name="developer_id"', false)
            ->assertSee('name="tour_3d_url"', false)
            ->assertSee('id="poi-rows"', false);

        $this->post(route('account.properties.store', ['locale' => 'en']), [
            'title' => 'New family home',
            'description' => 'A comfortable home with a garden.',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 125000,
            'currency' => 'USD',
            'developer_id' => $developer->id,
            'agent_name' => 'B-Realty',
            'agent_phone' => '+243819429904',
            'tour_3d_url' => 'https://example.com/tour',
            'floor_plan_url' => 'https://example.com/plan.png',
            'city' => 'Kinshasa',
            'latitude' => -4.305,
            'longitude' => 15.307,
            'property_condition' => 'Excellent',
            'title_status' => 'pending_review',
            'floors' => 2,
            'heating' => 'Central',
            'air_conditioning' => 'Split AC',
            'flooring' => 'Marble',
            'interior_details' => 'Fully equipped kitchen.',
            'roof_type' => 'Concrete slab',
            'exterior_details' => 'Fenced garden.',
            'water_source' => 'Mixed',
            'hoa_fee' => 150,
            'appliances' => 'Refrigerator, Oven',
            'appliance_options' => ['refrigerator'],
            'amenities' => ['pool'],
            'points_of_interest' => [
                ['name' => 'École du quartier', 'category' => 'school', 'distance_km' => 1.2],
            ],
            'ownership_clarity' => 'Title registered at the land registry.',
            'features' => [
                'bedrooms' => 3,
                'bathrooms' => 2,
                'area' => 140,
                'equipements' => 'Garden, Security',
            ],
        ])->assertRedirect($listUrl);

        $newProperty = Property::where('title', 'New family home')->firstOrFail();
        $this->assertSame($agent->id, $newProperty->agent_id);
        $this->assertSame($agent->id, $newProperty->owner_id);
        $this->assertFalse($newProperty->published);
        $this->assertEquals(-4.305, (float) $newProperty->latitude);
        $this->assertEquals(15.307, (float) $newProperty->longitude);
        $this->assertSame(['pool', 'Garden', 'Security'], $newProperty->features->equipements);
        $this->assertSame('Excellent', $newProperty->property_condition);
        $this->assertSame('pending_review', $newProperty->title_status);
        $this->assertSame(2, $newProperty->floors);
        $this->assertSame(['refrigerator', 'Refrigerator', 'Oven'], $newProperty->appliances);
        $this->assertSame($developer->id, $newProperty->developer_id);
        $this->assertSame('B-Realty', $newProperty->agent_name);
        $this->assertSame('+243819429904', $newProperty->agent_phone);
        $this->assertSame('https://example.com/tour', $newProperty->tour_3d_url);
        $this->assertSame('https://example.com/plan.png', $newProperty->floor_plan_url);
        $this->assertSame('École du quartier', $newProperty->pointsOfInterest()->firstOrFail()->name);
        $this->assertSame('Title registered at the land registry.', $newProperty->ownership_clarity);

        $this->get(route('account.properties.edit', ['locale' => 'en', 'property' => $newProperty]))
            ->assertOk()
            ->assertSee('New family home');

        $this->put(route('account.properties.update', ['locale' => 'en', 'property' => $newProperty]), [
            'title' => 'Updated family home',
            'description' => 'Updated description.',
            'type' => 'furnished_apartment',
            'listing_type' => 'sale',
            'price' => 130000,
            'currency' => 'USD',
            'city' => 'Kinshasa',
            'features' => ['bedrooms' => 4],
        ])->assertRedirect($listUrl);
        $this->assertDatabaseHas('properties', [
            'id' => $newProperty->id,
            'title' => 'Updated family home',
            'type' => 'furnished_apartment',
        ]);

        $this->get($listUrl.'?status=published')
            ->assertOk()
            ->assertSee('Published apartment')
            ->assertDontSee('Updated family home');
        $this->delete(route('account.properties.destroy', ['locale' => 'en', 'property' => $property]))
            ->assertRedirect($listUrl);
        $this->assertDatabaseHas('properties', ['id' => $property->id, 'published' => false]);
        $this->assertDatabaseHas('properties', ['id' => $otherProperty->id, 'published' => true]);
    }

    public function test_agent_cannot_edit_another_agents_property(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $otherAgent = User::factory()->create(['role' => 'agent']);
        $property = $otherAgent->assignedProperties()->create([
            'owner_id' => $otherAgent->id,
            'title' => 'Private listing',
            'description' => 'Another agent owns this.',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 100000,
            'city' => 'Kinshasa',
        ]);

        $this->actingAs($agent)
            ->get(route('account.properties.edit', ['locale' => 'en', 'property' => $property]))
            ->assertNotFound();
    }

    public function test_agent_can_delete_only_an_image_attached_to_their_property(): void
    {
        Storage::fake('public');

        $agent = User::factory()->create(['role' => 'agent']);
        $anotherAgent = User::factory()->create(['role' => 'agent']);
        $property = $agent->assignedProperties()->create([
            'owner_id' => $agent->id,
            'title' => 'Agent property',
            'description' => 'A property with an image.',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 100000,
            'city' => 'Kinshasa',
        ]);
        $otherProperty = $anotherAgent->assignedProperties()->create([
            'owner_id' => $anotherAgent->id,
            'title' => 'Other agent property',
            'description' => 'A property belonging to another agent.',
            'type' => 'apartment',
            'listing_type' => 'rent',
            'price' => 500,
            'city' => 'Goma',
        ]);
        $image = $property->addMedia(UploadedFile::fake()->image('home.jpg'))->toMediaCollection('images');
        $otherImage = $otherProperty->addMedia(UploadedFile::fake()->image('other-home.jpg'))->toMediaCollection('images');

        $this->actingAs($agent)
            ->get(route('account.properties.edit', ['locale' => 'en', 'property' => $property]))
            ->assertOk()
            ->assertSee('form="delete-image-'.$image->id.'"', false)
            ->assertSee(route('account.properties.images.destroy', [
                'locale' => 'en',
                'property' => $property,
                'media' => $image,
            ]), false);

        $this->actingAs($agent)
            ->delete(route('account.properties.images.destroy', [
                'locale' => 'en',
                'property' => $property,
                'media' => $image,
            ]))
            ->assertRedirect(route('account.properties.edit', ['locale' => 'en', 'property' => $property]));

        $this->assertDatabaseMissing('media', ['id' => $image->id]);
        Storage::disk('public')->assertMissing($image->getPathRelativeToRoot());

        $this->delete(route('account.properties.images.destroy', [
            'locale' => 'en',
            'property' => $property,
            'media' => $otherImage,
        ]))->assertNotFound();

        $this->assertDatabaseHas('media', ['id' => $otherImage->id]);
    }

    public function test_property_image_limit_counts_existing_and_new_images_together(): void
    {
        Storage::fake('public');
        $agent = User::factory()->create(['role' => 'agent']);
        $property = $agent->assignedProperties()->create([
            'owner_id' => $agent->id,
            'title' => 'Five image limit',
            'description' => 'A property with existing images.',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 100000,
            'city' => 'Kinshasa',
        ]);

        foreach (range(1, 4) as $number) {
            $property->addMedia(UploadedFile::fake()->image("existing-{$number}.jpg"))
                ->toMediaCollection('images');
        }

        $this->actingAs($agent)
            ->get(route('account.properties.edit', ['locale' => 'en', 'property' => $property]))
            ->assertOk()
            ->assertSee('data-max-new="1"', false);

        $this->actingAs($agent)
            ->from(route('account.properties.edit', ['locale' => 'en', 'property' => $property]))
            ->put(route('account.properties.update', ['locale' => 'en', 'property' => $property]), [
                'title' => $property->title,
                'description' => $property->description,
                'type' => $property->type,
                'listing_type' => $property->listing_type,
                'price' => $property->price,
                'currency' => 'USD',
                'city' => $property->city,
                'images' => [
                    UploadedFile::fake()->image('new-one.jpg'),
                    UploadedFile::fake()->image('new-two.jpg'),
                ],
            ])
            ->assertSessionHasErrors('images');

        $this->assertSame(4, $property->getMedia('images')->count());

        $this->actingAs($agent)
            ->put(route('account.properties.update', ['locale' => 'en', 'property' => $property]), [
                'title' => $property->title,
                'description' => $property->description,
                'type' => $property->type,
                'listing_type' => $property->listing_type,
                'price' => $property->price,
                'currency' => 'USD',
                'city' => $property->city,
                'images' => [UploadedFile::fake()->image('fifth-image.jpg')],
            ])
            ->assertRedirect(route('account.properties.index', ['locale' => 'en']));

        $this->assertSame(5, $property->fresh()->getMedia('images')->count());
    }
}
