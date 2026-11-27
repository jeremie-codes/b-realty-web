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
            'type' => ['sometimes', 'in:house,land,apartment,commercial,other'],
            'listing_type' => ['sometimes', 'in:sale,rent'],
            'city' => ['sometimes', 'string', 'max:100'],
            'neighborhood' => ['sometimes', 'string', 'max:100'],
            'min_price' => ['sometimes', 'numeric', 'min:0'],
            'max_price' => ['sometimes', 'numeric', 'min:0'],
            'search' => ['sometimes', 'string', 'max:100'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);
        $query = Property::query()->where('published', true)->with(['features', 'media']);

        foreach (['type', 'listing_type', 'city', 'neighborhood'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->string($filter)->value());
            }
        }

        if ($request->filled('min_price')) $query->where('price', '>=', $request->input('min_price'));
        if ($request->filled('max_price')) $query->where('price', '<=', $request->input('max_price'));
        if ($request->filled('search')) {
            $term = '%'.$request->string('search')->value().'%';
            $query->where(fn ($q) => $q->where('title', 'like', $term)->orWhere('city', 'like', $term)->orWhere('neighborhood', 'like', $term));
        }

        $properties = $query->latest()->paginate((int) $request->input('per_page', 15));

        return response()->json($properties->through(fn (Property $property) => $this->present($property)));
    }

    public function show(Property $property): JsonResponse
    {
        abort_unless($property->published, 404);
        $property->load(['features', 'media', 'agent:id,name,phone']);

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
