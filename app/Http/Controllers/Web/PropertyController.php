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
            'sort' => ['sometimes', 'nullable', 'in:newest,oldest,price_asc,price_desc'],
            'view' => ['sometimes', 'nullable', 'in:grid,map'],
        ]);

        $query = Property::where('published', true)
            ->with(['features', 'media', 'agent'])
            ->when(auth()->check(), fn ($query) => $query->withExists([
                'favorites as is_favorite' => fn ($favorites) => $favorites->where('user_id', auth()->id()),
            ]));
        if (! empty($filters['search'])) {
            $term = '%' . $filters['search'] . '%';
            $query->where(fn ($q) => $q->where('title', 'like', $term)->orWhere('description', 'like', $term));
        }
        if (! empty($filters['city'])) {
            $term = '%' . $filters['city'] . '%';
            $query->where(fn ($q) => $q->where('city', 'like', $term)->orWhere('neighborhood', 'like', $term)->orWhere('address', 'like', $term));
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

        match ($filters['sort'] ?? 'newest') {
            'oldest' => $query->oldest(),
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default => $query->latest(),
        };

        $mapProperties = (clone $query)
            ->withoutEagerLoads()
            ->get(['id', 'title', 'price', 'currency', 'latitude', 'longitude', 'neighborhood', 'city']);
        $properties = $query->paginate(12)->withQueryString();
        $propertyTypes = Property::where('published', true)->distinct()->orderBy('type')->pluck('type');

        return view('properties.index', compact('properties', 'propertyTypes', 'mapProperties'));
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
