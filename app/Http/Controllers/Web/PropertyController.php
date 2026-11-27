<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request): View
    {
        $properties = Property::where('published', true)
            ->with(['features', 'media'])
            ->when($request->filled('city'), fn ($query) => $query->where('city', $request->string('city')))
            ->latest()->paginate(12)->withQueryString();

        return view('b-realty.properties.index', compact('properties'));
    }

    public function show(Property $property): View
    {
        abort_unless($property->published, 404);

        return view('b-realty.properties.show', ['property' => $property->load(['features', 'media', 'agent'])]);
    }
}
