<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $favorites = $request->user()->favorites()
            ->whereHas('property', fn ($query) => $query->where('published', true))
            ->with(['property.features', 'property.media', 'property.developer', 'property.pointsOfInterest'])
            ->latest()->paginate(20);

        return response()->json($favorites->through(fn ($favorite) => [
            'id' => $favorite->id,
            'created_at' => $favorite->created_at,
            'property' => $favorite->property ? [...$favorite->property->toArray(), 'images' => $favorite->property->getMedia('images')->map(fn ($media) => [
                'id' => $media->id,
                'url' => $media->getUrl(),
                'thumbnail_url' => $media->getUrl(),
            ])->values()] : null,
        ]));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(['property_id' => ['required', 'integer', 'exists:properties,id']]);
        $property = Property::where('published', true)->findOrFail($data['property_id']);
        $favorite = Favorite::firstOrCreate(['user_id' => $request->user()->id, 'property_id' => $property->id]);

        return response()->json(['data' => $favorite->load('property')], 201);
    }

    public function destroy(Request $request, Property $property): JsonResponse
    {
        $request->user()->favorites()->where('property_id', $property->id)->delete();

        return response()->json(['message' => 'Favorite removed.']);
    }
}
