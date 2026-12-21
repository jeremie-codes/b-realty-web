<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Property;
use App\Models\PropertyViewingRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'city' => ['sometimes', 'nullable', 'string', 'max:100'],
            'type' => ['sometimes', 'nullable', 'string', 'max:40'],
            'listing_type' => ['sometimes', 'nullable', 'in:sale,rent'],
            'min_price' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'max_price' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'bedrooms' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:30'],
            'bathrooms' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:30'],
            'min_area' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'title_status' => ['sometimes', 'nullable', 'in:verified,pending_review,under_review'],
            'condition' => ['sometimes', 'nullable', 'in:new,excellent,good,fair,needs_work'],
            'verified_only' => ['sometimes', 'nullable', 'boolean'],
            'nearby_lat' => ['sometimes', 'nullable', 'required_with:nearby_lng', 'numeric', 'between:-90,90'],
            'nearby_lng' => ['sometimes', 'nullable', 'required_with:nearby_lat', 'numeric', 'between:-180,180'],
            'nearby_radius' => ['sometimes', 'nullable', 'in:0,5,10,25,50,100'],
            'sort' => ['sometimes', 'nullable', 'in:newest,oldest,price_asc,price_desc,distance'],
            'view' => ['sometimes', 'nullable', 'in:grid,map'],
        ]);
        $filters['listing_type'] = array_key_exists('listing_type', $filters)
            ? $filters['listing_type']
            : 'sale';

        $query = Property::where('published', true)
            ->with(['features', 'media', 'agent'])
            ->when(auth()->check(), fn ($query) => $query->withExists([
                'favorites as is_favorite' => fn ($favorites) => $favorites->where('user_id', auth()->id()),
            ]));
        if (! empty($filters['search'])) {
            $term = '%' . $filters['search'] . '%';
            $query->where(fn ($q) => $q
                ->where('title', 'like', $term)
                ->orWhere('description', 'like', $term)
                ->orWhere('city', 'like', $term)
                ->orWhere('neighborhood', 'like', $term)
                ->orWhere('address', 'like', $term));
        }
        if (! empty($filters['city'])) {
            $query->where('city', $filters['city']);
        }
        foreach (['type', 'listing_type'] as $field) {
            if (! empty($filters[$field])) $query->where($field, $filters[$field]);
        }
        foreach (['min_price' => '>=', 'max_price' => '<='] as $field => $operator) {
            if (isset($filters[$field]) && $filters[$field] !== '') $query->where('price', $operator, $filters[$field]);
        }
        foreach (['bedrooms', 'bathrooms'] as $feature) {
            if (isset($filters[$feature]) && $filters[$feature] !== '') {
                $query->whereHas('features', fn ($q) => $q->where($feature, '>=', $filters[$feature]));
            }
        }
        if (isset($filters['min_area']) && $filters['min_area'] !== '') {
            $query->whereHas('features', fn ($q) => $q->where('area', '>=', $filters['min_area']));
        }
        if (! empty($filters['title_status'])) {
            $query->where('title_status', $filters['title_status']);
        }
        if (! empty($filters['condition'])) {
            $condition = str_replace('_', ' ', $filters['condition']);
            $query->whereRaw("LOWER(REPLACE(property_condition, '_', ' ')) = ?", [$condition]);
        }
        if (! empty($filters['verified_only'])) {
            $query->where('verified', true);
        }

        $nearbyActive = isset($filters['nearby_lat'], $filters['nearby_lng']);
        if ($nearbyActive) {
            $latitude = (float) $filters['nearby_lat'];
            $longitude = (float) $filters['nearby_lng'];
            $distanceSql = '(6371 * 2 * ASIN(SQRT(POWER(SIN(RADIANS(latitude - ?) / 2), 2) + COS(RADIANS(?)) * COS(RADIANS(latitude)) * POWER(SIN(RADIANS(longitude - ?) / 2), 2))))';
            $distanceBindings = [$latitude, $latitude, $longitude];

            $query->whereNotNull('latitude')->whereNotNull('longitude');
            if ((int) ($filters['nearby_radius'] ?? 50) > 0) {
                $query->whereRaw($distanceSql.' <= ?', [...$distanceBindings, (int) ($filters['nearby_radius'] ?? 50)]);
            }
        }

        $sort = $filters['sort'] ?? ($nearbyActive ? 'distance' : 'newest');
        match ($sort) {
            'oldest' => $query->oldest(),
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'distance' => $nearbyActive
                ? $query->orderByRaw($distanceSql.' ASC', $distanceBindings)
                : $query->latest(),
            default => $query->latest(),
        };

        $mapProperties = (clone $query)
            ->withoutEagerLoads()
            ->get(['id', 'title', 'price', 'currency', 'latitude', 'longitude', 'neighborhood', 'city']);
        $properties = $query->paginate(12)->withQueryString();
        $priceMax = max(100000, (int) ceil((float) Property::where('published', true)->max('price')));
        $priceMax = max($priceMax, (int) ($filters['max_price'] ?? 0));

        return view('properties.index', compact('properties', 'mapProperties', 'filters', 'priceMax', 'nearbyActive'));
    }
    public function show(string $locale, Property $property): View
    {
        abort_unless($property->published, 404);

        if (auth()->check()) {
            $property->loadExists(['favorites as is_favorite' => fn ($query) => $query->where('user_id', auth()->id())]);
        }

        return view('properties.show', ['property' => $property->load(['features', 'media', 'agent'])]);
    }

    public function requestViewing(Request $request, string $locale, Property $property): RedirectResponse
    {
        $client = $request->user();
        abort_unless($client->role === 'client' && $client->status === 'active', 403);
        abort_unless($property->published, 404);

        $agent = $property->agent;
        if (! $agent || $agent->role !== 'agent' || $agent->status !== 'active') {
            return back()->withErrors([
                'viewing_request' => __('messages.viewing_agent_unavailable'),
            ]);
        }

        $data = $request->validate([
            'preferred_at' => ['required', 'date', 'after:now'],
            'message' => ['nullable', 'string', 'max:3000'],
        ]);

        PropertyViewingRequest::create([
            ...$data,
            'property_id' => $property->id,
            'client_id' => $client->id,
            'agent_id' => $agent->id,
            'status' => 'pending',
        ]);

        return back()->with('status', __('messages.viewing_request_sent'));
    }

    public function requestInformation(Request $request, string $locale, Property $property): RedirectResponse
    {
        abort_unless($property->published, 404);

        $data = $request->validate([
            'contact_name' => ['required', 'string', 'max:150'],
            'contact_email' => ['required', 'email', 'max:190'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'contact_message' => ['required', 'string', 'max:3000'],
        ]);

        Contact::create([
            'name' => $data['contact_name'],
            'email' => $data['contact_email'],
            'phone' => $data['contact_phone'],
            'message' => $data['contact_message'],
            'property_id' => $property->id,
            'status' => 'pending',
        ]);

        return back()->with('status', __('messages.contact_request_sent'));
    }
}
