<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyFavoritesTest extends TestCase
{
    use RefreshDatabase;

    public function test_favorite_button_tracks_the_authenticated_users_favorite(): void
    {
        $user = User::factory()->create();
        $property = Property::create([
            'owner_id' => $user->id,
            'title' => 'Favorite property',
            'description' => 'A property for the favorites test.',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 100000,
            'city' => 'Paris',
            'published' => true,
        ]);
        $listingUrl = route('properties.index', ['locale' => 'en']);

        $this->actingAs($user)
            ->from($listingUrl)
            ->get($listingUrl)
            ->assertOk()
            ->assertSee('icon-heart')
            ->assertDontSee('icon-trash');

        $this->from($listingUrl)
            ->post(route('account.favorites.store', ['locale' => 'en', 'property' => $property]))
            ->assertRedirect($listingUrl);

        $this->assertDatabaseHas('favorites', [
            'user_id' => $user->id,
            'property_id' => $property->id,
        ]);
        $this->get($listingUrl)
            ->assertSee('fill="#dc3545"', false)
            ->assertDontSee('icon-trash')
            ->assertDontSee('icon-heart');

        $this->from($listingUrl)
            ->delete(route('account.favorites.destroy', ['locale' => 'en', 'property' => $property]))
            ->assertRedirect($listingUrl);

        $this->assertDatabaseMissing('favorites', [
            'user_id' => $user->id,
            'property_id' => $property->id,
        ]);
        $this->get($listingUrl)
            ->assertSee('icon-heart')
            ->assertDontSee('icon-trash');
    }
}
