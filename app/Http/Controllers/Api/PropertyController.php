<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'type' => ['sometimes', 'in:house,land,apartment,furnished_apartment,commercial,other'],
            'listing_type' => ['sometimes', 'in:sale,rent,rent_furnished,rent_unfurnished'],
            'city' => ['sometimes', 'string', 'max:100'],
            'neighborhood' => ['sometimes', 'string', 'max:100'],
            'min_price' => ['sometimes', 'numeric', 'min:0'],
            'max_price' => ['sometimes', 'numeric', 'min:0'],
            'bedrooms' => ['sometimes', 'integer', 'min:0', 'max:30'],
            'bathrooms' => ['sometimes', 'integer', 'min:0', 'max:30'],
            'min_area' => ['sometimes', 'numeric', 'min:0'],
            'min_lot_size' => ['sometimes', 'numeric', 'min:0'],
            'min_year_built' => ['sometimes', 'integer', 'min:1800', 'max:'.now()->year],
            'min_parking_spaces' => ['sometimes', 'integer', 'min:0', 'max:65535'],
            'floors' => ['sometimes', 'integer', 'min:0', 'max:65535'],
            'title_status' => ['sometimes', 'in:verified,pending_review,under_review'],
            'condition' => ['sometimes', 'in:new,excellent,good,fair,needs_work'],
            'verified_only' => ['sometimes', 'boolean'],
            'search' => ['sometimes', 'string', 'max:100'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);
        $query = Property::query()
            ->where('published', true)
            ->where(fn ($query) => $query->whereNull('agent_id')->orWhereHas('agent', fn ($agent) => $agent
                ->where('role', 'agent')->where('status', 'active')->where('agent_verification_status', 'verified')))
            ->orderByDesc('is_premium')
            ->with(['features', 'media', 'developer', 'pointsOfInterest']);
        if ($request->user()) {
            $query->withExists(['favorites as is_favorite' => fn ($favorites) => $favorites->where('user_id', $request->user()->id)]);
        }

        foreach (['type', 'city', 'neighborhood'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->string($filter)->value());
            }
        }
        if ($request->filled('listing_type')) {
            $listingType = $request->string('listing_type')->value();
            if ($listingType === 'rent') {
                $query->whereIn('listing_type', ['rent', 'rent_furnished', 'rent_unfurnished']);
            } else {
                $query->where('listing_type', $listingType);
            }
        }

        if ($request->filled('min_price')) $query->where('price', '>=', $request->input('min_price'));
        if ($request->filled('max_price')) $query->where('price', '<=', $request->input('max_price'));
        foreach (['bedrooms', 'bathrooms'] as $feature) {
            if ($request->filled($feature)) {
                $query->whereHas('features', fn ($q) => $q->where($feature, '>=', $request->input($feature)));
            }
        }
        foreach ([
            'min_area' => 'area',
            'min_lot_size' => 'lot_size',
            'min_year_built' => 'year_built',
            'min_parking_spaces' => 'parking_spaces',
        ] as $filter => $feature) {
            if ($request->filled($filter)) {
                $query->whereHas('features', fn ($q) => $q->where($feature, '>=', $request->input($filter)));
            }
        }
        if ($request->filled('floors')) $query->where('floors', '>=', $request->input('floors'));
        if ($request->filled('title_status')) $query->where('title_status', $request->input('title_status'));
        if ($request->filled('condition')) {
            $condition = str_replace('_', ' ', $request->input('condition'));
            $query->whereRaw("LOWER(REPLACE(property_condition, '_', ' ')) = ?", [$condition]);
        }
        if ($request->boolean('verified_only')) $query->where('verified', true);
        if ($request->filled('search')) {
            $term = '%'.$request->string('search')->value().'%';
            $query->where(fn ($q) => $q->where('title', 'like', $term)->orWhere('city', 'like', $term)->orWhere('neighborhood', 'like', $term));
        }

        $properties = $query->latest()->paginate((int) $request->input('per_page', 15));

        return response()->json($properties->through(fn (Property $property) => $this->present($property)));
    }

    public function show(Request $request, Property $property): JsonResponse
    {
        abort_unless($property->published, 404);
        abort_if($property->agent_id !== null && ! $property->agent?->isVerifiedAgent(), 404);
        $property->load(['features', 'media', 'agent:id,name,phone', 'developer', 'pointsOfInterest']);
        if ($request->user()) {
            $property->setAttribute('is_favorite', $property->favorites()->where('user_id', $request->user()->id)->exists());
        }

        return response()->json(['data' => $this->present($property)]);
    }

    private function present(Property $property): array
    {
        return [...$property->toArray(), 'images' => $property->getMedia('images')->map(fn ($media) => [
            'id' => $media->id,
            'url' => $media->getUrl(),
            'thumbnail_url' => $media->hasGeneratedConversion('thumb') ? $media->getUrl('thumb') : $media->getUrl(),
        ])->values()];
    }
}
