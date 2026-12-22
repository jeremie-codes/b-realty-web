<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\Property;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AccountPropertyController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureAgent($request);

        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'nullable', 'in:published,draft'],
        ]);

        $properties = $request->user()->assignedProperties()
            ->with(['features', 'media'])
            ->when(! empty($filters['search']), function ($query) use ($filters): void {
                $term = '%'.$filters['search'].'%';
                $query->where(fn ($query) => $query
                    ->where('title', 'like', $term)
                    ->orWhere('city', 'like', $term));
            })
            ->when(isset($filters['status']), fn ($query) => $query->where('published', $filters['status'] === 'published'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('account.properties', compact('properties'));
    }

    public function create(Request $request): View
    {
        $this->ensureAgent($request);

        return view('account.add', ['developers' => $this->availableDevelopers()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAgent($request);
        $data = $this->validateProperty($request);
        $features = $data['features'] ?? [];
        $amenities = $data['amenities'] ?? [];
        $applianceOptions = $data['appliance_options'] ?? [];
        $images = $data['images'] ?? [];
        $pointsOfInterest = $data['points_of_interest'] ?? [];
        unset($data['features'], $data['amenities'], $data['appliance_options'], $data['images'], $data['points_of_interest']);
        $features = $this->normalizeFeatures($features, $amenities);
        $data = $this->normalizePropertyDetails($data, $applianceOptions);

        DB::transaction(function () use ($request, $data, $features, $images, $pointsOfInterest): void {
            $property = $request->user()->assignedProperties()->create([
                ...$data,
                'owner_id' => $request->user()->id,
                'published' => false,
            ]);

            $property->features()->create($features);
            $property->pointsOfInterest()->createMany($pointsOfInterest);

            foreach ($images as $image) {
                $property->addMedia($image)->toMediaCollection('images');
            }
        });

        return redirect()->route('account.properties.index')
            ->with('status', $this->message('Property submitted as a draft.', 'Bien enregistré comme brouillon.'));
    }

    public function edit(Request $request, string $locale, Property $property): View
    {
        $this->ensureAgent($request);
        $this->authorizeProperty($request, $property);

        return view('account.add', [
            'property' => $property->load(['features', 'media', 'pointsOfInterest']),
            'developers' => $this->availableDevelopers(),
        ]);
    }

    public function destroyImage(Request $request, string $locale, Property $property, Media $media): RedirectResponse
    {
        $this->ensureAgent($request);
        $this->authorizeProperty($request, $property);

        $property->media()
            ->whereKey($media->getKey())
            ->where('collection_name', 'images')
            ->firstOrFail()
            ->delete();

        return redirect()->route('account.properties.edit', $property)
            ->with('status', $this->message('Image deleted.', 'Image supprimée.'));
    }

    public function update(Request $request, string $locale, Property $property): RedirectResponse
    {
        $this->ensureAgent($request);
        $this->authorizeProperty($request, $property);
        $data = $this->validateProperty($request, $property);
        $features = $data['features'] ?? [];
        $amenities = $data['amenities'] ?? [];
        $applianceOptions = $data['appliance_options'] ?? [];
        $images = $data['images'] ?? [];
        $pointsOfInterest = $data['points_of_interest'] ?? [];
        unset($data['features'], $data['amenities'], $data['appliance_options'], $data['images'], $data['points_of_interest']);
        $features = $this->normalizeFeatures($features, $amenities);
        $data = $this->normalizePropertyDetails($data, $applianceOptions);

        DB::transaction(function () use ($property, $data, $features, $images, $pointsOfInterest): void {
            $property->update($data);
            $property->features()->updateOrCreate([], $features);
            $property->pointsOfInterest()->delete();
            $property->pointsOfInterest()->createMany($pointsOfInterest);

            foreach ($images as $image) {
                $property->addMedia($image)->toMediaCollection('images');
            }
        });

        return redirect()->route('account.properties.index')
            ->with('status', $this->message('Property updated successfully.', 'Bien mis à jour.'));
    }

    public function destroy(Request $request, string $locale, Property $property): RedirectResponse
    {
        $this->ensureAgent($request);
        $this->authorizeProperty($request, $property);
        $property->update(['published' => false]);

        return redirect()->route('account.properties.index')
            ->with('status', $this->message('Property unpublished.', 'Bien retiré de la publication.'));
    }

    private function validateProperty(Request $request, ?Property $property = null): array
    {
        $pointsOfInterest = $request->input('points_of_interest', []);
        if (is_array($pointsOfInterest)) {
            $request->merge([
                'points_of_interest' => array_values(array_filter(
                    $pointsOfInterest,
                    fn ($point): bool => is_array($point) && filled($point['name'] ?? null)
                )),
            ]);
        }

        $existingImageCount = $property
            ? $property->media()->where('collection_name', 'images')->count()
            : 0;
        if ($existingImageCount > 5) {
            throw ValidationException::withMessages([
                'images' => $this->message(
                    'This property already exceeds the five-image limit. Delete images before saving.',
                    'Ce bien dépasse déjà la limite de cinq images. Supprimez des images avant d’enregistrer.'
                ),
            ]);
        }

        $maxNewImages = max(0, 5 - $existingImageCount);

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'type' => ['required', 'in:house,land,apartment,furnished_apartment,commercial,other'],
            'listing_type' => ['required', 'in:sale,rent,rent_furnished,rent_unfurnished'],
            'price' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'in:USD,CDF,EUR'],
            'developer_id' => ['nullable', 'exists:partners,id'],
            'agent_name' => ['nullable', 'string', 'max:100'],
            'agent_phone' => ['nullable', 'string', 'max:30'],
            'tour_3d_url' => ['nullable', 'url', 'max:2048'],
            'floor_plan_url' => ['nullable', 'url', 'max:2048'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'neighborhood' => ['nullable', 'string', 'max:100'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'title_status' => ['nullable', 'in:verified,pending_review,under_review'],
            'property_condition' => ['nullable', 'string', 'max:100'],
            'floors' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'heating' => ['nullable', 'string', 'max:100'],
            'air_conditioning' => ['nullable', 'string', 'max:100'],
            'flooring' => ['nullable', 'string', 'max:100'],
            'interior_details' => ['nullable', 'string', 'max:5000'],
            'roof_type' => ['nullable', 'string', 'max:100'],
            'exterior_details' => ['nullable', 'string', 'max:5000'],
            'water_source' => ['nullable', 'string', 'max:100'],
            'hoa_fee' => ['nullable', 'numeric', 'min:0'],
            'appliances' => ['nullable', 'string', 'max:1000'],
            'appliance_options' => ['sometimes', 'array'],
            'appliance_options.*' => ['string', 'in:refrigerator,stove,microwave,dishwasher,washer,dryer,water_heater,air_conditioner'],
            'ownership_clarity' => ['nullable', 'string', 'max:5000'],
            'amenities' => ['sometimes', 'array'],
            'amenities.*' => ['string', 'in:pool,garden,security,generator,water_tank,solar_panels,balcony,terrace,garage,fence,gym,laundry,storage,servant_quarters,cctv'],
            'features' => ['sometimes', 'array'],
            'features.bedrooms' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'features.bathrooms' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'features.area' => ['nullable', 'numeric', 'min:0'],
            'features.lot_size' => ['nullable', 'numeric', 'min:0'],
            'features.year_built' => ['nullable', 'integer', 'min:1800', 'max:'.now()->year],
            'features.parking_spaces' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'features.equipements' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'points_of_interest' => ['sometimes', 'array', 'max:20'],
            'points_of_interest.*.name' => ['required', 'string', 'max:150'],
            'points_of_interest.*.category' => ['required', 'in:school,hospital,transport,market,bank,restaurant,other'],
            'points_of_interest.*.distance_km' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'images' => ['sometimes', 'array', 'max:'.$maxNewImages],
            'images.*' => ['image', 'max:10240'],
        ]);
    }

    private function ensureAgent(Request $request): void
    {
        abort_unless($request->user()?->role === 'agent' && $request->user()?->status === 'active', 403);
    }

    private function authorizeProperty(Request $request, Property $property): void
    {
        abort_unless($property->agent_id === $request->user()->id, 404);
    }

    private function message(string $english, string $french): string
    {
        return app()->getLocale() === 'en' ? $english : $french;
    }

    private function normalizeFeatures(array $features, array $amenities): array
    {
        $customAmenities = is_string($features['equipements'] ?? null)
            ? explode(',', $features['equipements'])
            : [];
        $features['equipements'] = array_values(array_unique(array_filter(
            array_map('trim', [...$amenities, ...$customAmenities]),
            fn (string $equipment): bool => $equipment !== ''
        )));

        return $features;
    }

    private function normalizePropertyDetails(array $data, array $applianceOptions): array
    {
        $customAppliances = is_string($data['appliances'] ?? null)
            ? explode(',', $data['appliances'])
            : [];
        $data['appliances'] = array_values(array_unique(array_filter(
            array_map('trim', [...$applianceOptions, ...$customAppliances]),
            fn (string $appliance): bool => $appliance !== ''
        )));

        return $data;
    }

    private function availableDevelopers(): Collection
    {
        return Partner::query()
            ->where('type', 'partner')
            ->where('published', true)
            ->orderBy('name')
            ->get(['id', 'name']);
    }
}
