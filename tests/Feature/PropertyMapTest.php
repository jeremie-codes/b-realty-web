<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyMapTest extends TestCase
{
    use RefreshDatabase;

    public function test_map_view_uses_search_results_and_links_markers_to_property_details(): void
    {
        $owner = User::factory()->create();
        $locatedProperty = Property::create([
            'owner_id' => $owner->id,
            'title' => 'Map listed property',
            'description' => 'A property with map coordinates.',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 100000,
            'city' => 'Kinshasa',
            'latitude' => -4.305,
            'longitude' => 15.307,
            'published' => true,
        ]);
        Property::create([
            'owner_id' => $owner->id,
            'title' => 'Unrelated property',
            'description' => 'A property outside the current search.',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 80000,
            'city' => 'Kinshasa',
            'published' => true,
        ]);

        $detailUrl = route('properties.show', ['locale' => 'en', 'property' => $locatedProperty]);

        $this->get(route('properties.index', [
            'locale' => 'en',
            'search' => 'Map listed',
            'view' => 'map',
        ]))
            ->assertOk()
            ->assertSee('realty-properties.css?v=', false)
            ->assertSee('data-rp-view="map"', false)
            ->assertDontSee('onclick="setView(', false)
            ->assertSee('<select name="city">', false)
            ->assertSee('value="Mbuji-Mayi"', false)
            ->assertSee('value="apartment"', false)
            ->assertSee('value="furnished_apartment"', false)
            ->assertSee('Apartment')
            ->assertSee('Residential house')
            ->assertSee('value="house"', false)
            ->assertSee('Commercial house')
            ->assertSee('value="commercial"', false)
            ->assertSee('value="land"', false)
            ->assertSee('Land')
            ->assertSee('<details class="rp-advanced" ', false)
            ->assertDontSee('<details class="rp-advanced" open', false)
            ->assertSee('property-map.js', false)
            ->assertSee('property-map.js?v=', false)
            ->assertSee('debugPropertyMap', false)
            ->assertSee('data-listings=', false)
            ->assertSee('data-locale="en"', false)
            ->assertSee('name="view" value="map"', false)
            ->assertSee($detailUrl, false)
            ->assertSee('1 properties shown on the map')
            ->assertDontSee('Unrelated property');
    }
}
