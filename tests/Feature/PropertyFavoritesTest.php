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

    public function test_favorite_button_is_hidden_from_guests_and_shown_on_property_details_for_signed_in_users(): void
    {
        $owner = User::factory()->create(['role' => 'agent']);
        $property = Property::create([
            'owner_id' => $owner->id,
            'title' => 'A property to save',
            'description' => 'A published property.',
            'type' => 'house',
            'listing_type' => 'sale',
            'price' => 100000,
            'city' => 'Paris',
            'published' => true,
        ]);
        $listingUrl = route('properties.index', ['locale' => 'en']);
        $detailUrl = route('properties.show', ['locale' => 'en', 'property' => $property]);

        $this->get($listingUrl)
            ->assertOk()
            ->assertDontSee('icon-heart');
        $this->get($detailUrl)
            ->assertOk()
            ->assertDontSee('icon-heart');

        $this->actingAs(User::factory()->create())
            ->get($detailUrl)
            ->assertOk()
            ->assertSee('icon-heart')
            ->assertSee('Add to favorites');
    }
}
