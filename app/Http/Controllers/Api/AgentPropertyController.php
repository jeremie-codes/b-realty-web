<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AgentPropertyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->ensureAgent($request);
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'nullable', 'in:published,draft'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);
        $properties = $request->user()->assignedProperties()->with(['features', 'media', 'developer', 'pointsOfInterest'])
            ->when(! empty($filters['search']), function ($query) use ($filters): void {
                $term = '%'.$filters['search'].'%';
                $query->where(fn ($q) => $q->where('title', 'like', $term)->orWhere('city', 'like', $term));
            })
            ->when(isset($filters['status']), fn ($query) => $query->where('published', $filters['status'] === 'published'))
            ->latest()->paginate((int) ($filters['per_page'] ?? 20));

        return response()->json($properties->through(fn (Property $property) => $this->present($property)));
    }

    public function show(Request $request, Property $property): JsonResponse
    {
        $this->ensureAgent($request);
        abort_unless($property->agent_id === $request->user()->id, 404);

        return response()->json(['data' => $this->present($property->load(['features', 'media', 'developer', 'pointsOfInterest']))]);
    }

    public function options(Request $request): JsonResponse
    {
        $this->ensureAgent($request);

        return response()->json(['developers' => Partner::query()->where('type', 'partner')->where('published', true)->orderBy('name')->get(['id', 'name'])]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->ensureAgent($request);
        $data = $this->validateProperty($request);
        $features = $data['features'] ?? [];
        $pointsOfInterest = $data['points_of_interest'] ?? [];
        $images = $request->file('images', []);
        unset($data['features'], $data['points_of_interest'], $data['images']);

        $property = DB::transaction(function () use ($request, $data, $features, $images, $pointsOfInterest) {
            $property = $request->user()->assignedProperties()->create([
                ...$data,
                'owner_id' => $request->user()->id,
                'published' => false,
            ]);
            $property->features()->create($features);
            $property->pointsOfInterest()->createMany($pointsOfInterest);
            foreach ($images as $image) $property->addMedia($image)->toMediaCollection('images');
            return $property;
        });

        return response()->json(['data' => $property->load(['features', 'media', 'developer', 'pointsOfInterest'])], 201);
    }

    public function update(Request $request, Property $property): JsonResponse
    {
        $this->ensureAgent($request);
        abort_unless($property->agent_id === $request->user()->id, 404);
        $data = $this->validateProperty($request, true);
        $features = $data['features'] ?? null;
        $pointsOfInterest = $data['points_of_interest'] ?? null;
        $images = $request->file('images', []);
        unset($data['features'], $data['points_of_interest'], $data['images']);

        $property->update($data);
        if ($features !== null) $property->features()->updateOrCreate([], $features);
        if ($pointsOfInterest !== null) {
            $property->pointsOfInterest()->delete();
            $property->pointsOfInterest()->createMany($pointsOfInterest);
        }
        foreach ($images as $image) $property->addMedia($image)->toMediaCollection('images');

        return response()->json(['data' => $property->fresh()->load(['features', 'media', 'developer', 'pointsOfInterest'])]);
    }

    public function destroy(Request $request, Property $property): JsonResponse
    {
        $this->ensureAgent($request);
        abort_unless($property->agent_id === $request->user()->id, 404);
        $property->update(['published' => false]);

        return response()->json(['message' => __('messages.property_unpublished')]);
    }

    public function destroyImage(Request $request, Property $property, Media $media): JsonResponse
    {
        $this->ensureAgent($request);
        abort_unless($property->agent_id === $request->user()->id, 404);
        $property->media()->whereKey($media->getKey())->where('collection_name', 'images')->firstOrFail()->delete();

        return response()->json(['message' => __('messages.property_image_deleted')]);
    }

    private function ensureAgent(Request $request): void
    {
        abort_unless($request->user()?->isVerifiedAgent(), 403);
    }

    private function validateProperty(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';
        $existingImageCount = $request->route('property') instanceof Property
            ? $request->route('property')->media()->where('collection_name', 'images')->count()
            : 0;
        $maxNewImages = max(0, 5 - $existingImageCount);

        return $request->validate([
            'title' => [$required, 'string', 'max:255'],
            'description' => [$required, 'string'],
            'type' => [$required, 'in:house,land,apartment,furnished_apartment,commercial,other'],
            'listing_type' => [$required, 'in:sale,rent,rent_furnished,rent_unfurnished'],
            'price' => [$required, 'numeric', 'min:0'],
            'currency' => ['sometimes', 'string', 'size:3'],
            'developer_id' => ['nullable', 'exists:partners,id'],
            'agent_name' => ['nullable', 'string', 'max:100'],
            'agent_phone' => ['nullable', 'string', 'max:30'],
            'tour_3d_url' => ['nullable', 'url', 'max:2048'],
            'floor_plan_url' => ['nullable', 'url', 'max:2048'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => [$required, 'string', 'max:100'],
            'neighborhood' => ['nullable', 'string', 'max:100'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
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
            'appliances' => ['nullable', 'array'],
            'appliances.*' => ['string', 'max:100'],
            'ownership_clarity' => ['nullable', 'string', 'max:5000'],
            'features' => ['sometimes', 'array'],
            'features.bedrooms' => ['nullable', 'integer', 'min:0'],
            'features.bathrooms' => ['nullable', 'integer', 'min:0'],
            'features.area' => ['nullable', 'numeric', 'min:0'],
            'features.lot_size' => ['nullable', 'numeric', 'min:0'],
            'features.year_built' => ['nullable', 'integer', 'min:1800', 'max:'.now()->year],
            'features.parking_spaces' => ['nullable', 'integer', 'min:0'],
            'features.equipements' => ['nullable', 'array'],
            'features.equipements.*' => ['string', 'max:100'],
            'points_of_interest' => ['sometimes', 'array', 'max:20'],
            'points_of_interest.*.name' => ['required', 'string', 'max:150'],
            'points_of_interest.*.category' => ['required', 'in:school,hospital,transport,market,bank,restaurant,other'],
            'points_of_interest.*.distance_km' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'images' => ['sometimes', 'array', 'max:'.$maxNewImages],
            'images.*' => ['image', 'max:10240'],
        ]);
    }

    private function present(Property $property): array
    {
        return [...$property->toArray(), 'images' => $property->getMedia('images')->map(fn (Media $media) => [
            'id' => $media->id,
            'url' => $media->getUrl(),
            'thumbnail_url' => $media->getUrl(),
        ])->values()];
    }
}
