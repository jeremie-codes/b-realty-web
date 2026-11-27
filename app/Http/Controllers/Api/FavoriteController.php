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
        return response()->json($request->user()->favorites()->with(['property.features', 'property.media'])->latest()->paginate(20));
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
