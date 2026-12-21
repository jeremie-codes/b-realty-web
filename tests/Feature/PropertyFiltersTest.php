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
            ->assertSee('Maison résidentielle')
            ->assertSee('Maison commerciale')
            ->assertSee('Terrain');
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
            ->assertDontSee('Too far home')
            ->assertDontSee('Other city home');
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
