<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyFiltersTest extends TestCase
{
    use RefreshDatabase;

    public function test_filter_offers_the_requested_property_type_labels_in_french(): void
    {
        $this->get(route('properties.index', ['locale' => 'fr']))
            ->assertOk()
            ->assertSee('Appartement')
            ->assertSee('Appartement meublé')
            ->assertSee('Maison résidentielle')
            ->assertSee('Maison commerciale')
            ->assertSee('Terrain');
    }

    public function test_api_accepts_furnished_apartment_as_a_property_type_filter(): void
    {
        $property = $this->createProperty(User::factory()->create(), [
            'title' => 'Furnished apartment listing',
            'type' => 'furnished_apartment',
        ], []);

        $this->getJson('/api/v1/properties?type=furnished_apartment')
            ->assertOk()
            ->assertJsonFragment([
                'id' => $property->id,
                'type' => 'furnished_apartment',
            ]);
    }

    public function test_advanced_filters_start_closed_and_open_when_an_advanced_filter_is_selected(): void
    {
        $defaultResponse = $this->get(route('properties.index', ['locale' => 'en']));
        $defaultResponse->assertOk();
        $this->assertDoesNotMatchRegularExpression(
            '/<details class="rp-advanced"\s+open(?:\s|>)/',
            $defaultResponse->getContent(),
        );

        $filteredResponse = $this->get(route('properties.index', [
            'locale' => 'en',
            'bedrooms' => 3,
        ]));
        $filteredResponse->assertOk();
        $this->assertMatchesRegularExpression(
            '/<details class="rp-advanced"\s+open(?:\s|>)/',
            $filteredResponse->getContent(),
        );
    }

    public function test_advanced_filters_and_nearby_radius_filter_public_properties(): void
    {
        $owner = User::factory()->create();
        $this->createProperty($owner, [
            'title' => 'Matching home',
            'city' => 'Kinshasa',
            'latitude' => -4.305,
            'longitude' => 15.307,
            'verified' => true,
            'title_status' => 'verified',
            'property_condition' => 'Excellent',
        ], ['bedrooms' => 3, 'area' => 140]);
        $this->createProperty($owner, [
            'title' => 'Too far home',
            'city' => 'Kinshasa',
            'latitude' => -5.305,
            'longitude' => 15.307,
            'verified' => true,
            'title_status' => 'verified',
            'property_condition' => 'Excellent',
        ], ['bedrooms' => 3, 'area' => 140]);
        $this->createProperty($owner, [
            'title' => 'Other city home',
            'city' => 'Goma',
            'latitude' => -4.305,
            'longitude' => 15.307,
            'verified' => true,
            'title_status' => 'verified',
            'property_condition' => 'Excellent',
        ], ['bedrooms' => 3, 'area' => 140]);

        $this->get(route('properties.index', [
            'locale' => 'en',
            'city' => 'Kinshasa',
            'min_price' => 100000,
            'max_price' => 200000,
            'bedrooms' => 3,
            'min_area' => 100,
            'title_status' => 'verified',
            'condition' => 'excellent',
            'verified_only' => 1,
            'nearby_lat' => -4.306,
            'nearby_lng' => 15.308,
            'nearby_radius' => 5,
            'sort' => 'distance',
        ]))
            ->assertOk()
            ->assertSee('Matching home')
            ->assertSee('rh-card-ver-icon', false)
            ->assertSee('rh-card-title-status', false)
            ->assertDontSee('Too far home')
            ->assertDontSee('Other city home');
    }

    public function test_filters_match_rental_subtypes_and_construction_features(): void
    {
        $owner = User::factory()->create();
        $matching = $this->createProperty($owner, [
            'title' => 'Matching furnished rental',
            'type' => 'furnished_apartment',
            'listing_type' => 'rent_furnished',
            'floors' => 2,
        ], [
            'bedrooms' => 3,
            'bathrooms' => 2,
            'area' => 120,
            'lot_size' => 700,
            'year_built' => 2015,
            'parking_spaces' => 2,
        ]);
        $this->createProperty($owner, [
            'title' => 'Nonmatching lease fixture',
            'listing_type' => 'rent_unfurnished',
            'floors' => 2,
        ], [
            'bedrooms' => 3,
            'bathrooms' => 2,
            'area' => 120,
            'lot_size' => 700,
            'year_built' => 2015,
            'parking_spaces' => 2,
        ]);
        $this->createProperty($owner, [
            'title' => 'Too few floors',
            'type' => 'furnished_apartment',
            'listing_type' => 'rent_furnished',
            'floors' => 1,
        ], [
            'bedrooms' => 3,
            'bathrooms' => 2,
            'area' => 120,
            'lot_size' => 700,
            'year_built' => 2015,
            'parking_spaces' => 2,
        ]);

        $this->get(route('properties.index', [
            'locale' => 'en',
            'type' => 'furnished_apartment',
            'listing_type' => 'rent_furnished',
            'bedrooms' => 3,
            'bathrooms' => 2,
            'min_area' => 100,
            'min_lot_size' => 500,
            'min_year_built' => 2010,
            'min_parking_spaces' => 1,
            'floors' => 2,
        ]))
            ->assertOk()
            ->assertSee($matching->title)
            ->assertDontSee('Nonmatching lease fixture')
            ->assertDontSee('Too few floors');
    }

    public function test_filters_require_selected_amenities_and_appliances(): void
    {
        $owner = User::factory()->create();
        $this->createProperty($owner, [
            'title' => 'Property with amenities',
            'appliances' => ['refrigerator', 'dishwasher'],
        ], [
            'equipements' => ['pool', 'garden'],
        ]);
        $this->createProperty($owner, [
            'title' => 'Property missing garden',
            'appliances' => ['refrigerator', 'dishwasher'],
        ], [
            'equipements' => ['pool'],
        ]);

        $this->get(route('properties.index', [
            'locale' => 'en',
            'amenities' => ['pool', 'garden'],
            'appliances' => ['refrigerator', 'dishwasher'],
        ]))
            ->assertOk()
            ->assertSee('Property with amenities')
            ->assertDontSee('Property missing garden');
    }

    public function test_maximum_price_filter_works_without_a_minimum_price(): void
    {
        $owner = User::factory()->create();
        $this->createProperty($owner, ['title' => 'Affordable home'], []);
        $expensive = $this->createProperty($owner, ['title' => 'Expensive home'], []);
        $expensive->update(['price' => 250000]);

        $this->get(route('properties.index', [
            'locale' => 'en',
            'max_price' => 200000,
        ]))
            ->assertOk()
            ->assertSee('Affordable home')
            ->assertDontSee('Expensive home');
    }

    private function createProperty(User $owner, array $attributes, array $features): Property
    {
        $property = Property::create([
            'owner_id' => $owner->id,
            'description' => 'A property for filter coverage.',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 150000,
            'city' => 'Kinshasa',
            'published' => true,
            ...$attributes,
        ]);
        $property->features()->create($features);

        return $property;
    }
}
