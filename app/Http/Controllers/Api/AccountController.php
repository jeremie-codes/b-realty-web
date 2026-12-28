<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        $properties = $user->role === 'agent' ? $user->assignedProperties() : $user->ownedProperties();
        $pendingVisits = $user->role === 'agent'
            ? $user->viewingRequestsAsAgent()->where('status', 'pending')->count()
            : $user->viewingRequestsAsClient()->where('status', 'pending')->count();

        return response()->json([
            'user' => $user,
            'stats' => [
                'properties_count' => (clone $properties)->count(),
                'pending_viewing_requests_count' => $pendingVisits,
                'favorites_count' => $user->favorites()->count(),
                'financing_applications_count' => $user->financingApplications()->count(),
            ],
            'recent_properties' => (clone $properties)->with(['features', 'media'])
                ->withExists(['favorites as is_favorite' => fn ($favorites) => $favorites->where('user_id', $user->id)])
                ->latest()->limit(3)->get()
                ->map(fn (Property $property) => $this->presentProperty($property)),
        ]);
    }

    public function profile(Request $request): JsonResponse
    {
        return response()->json(['user' => $request->user()]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'first_name' => ['nullable', 'string', 'max:100'],
            'post_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30', Rule::unique('users', 'phone')->ignore($user->id)],
            'language' => ['required', Rule::in(['fr', 'en'])],
            'professional_id' => [$user->role === 'agent' ? 'nullable' : 'prohibited', 'string', 'max:100', Rule::unique('users', 'professional_id')->ignore($user->id)],
        ]);

        if (filled($data['first_name'] ?? null) || filled($data['post_name'] ?? null) || filled($data['last_name'] ?? null)) {
            $data['name'] = implode(' ', array_filter(array_map('trim', [
                $data['first_name'] ?? '', $data['post_name'] ?? '', $data['last_name'] ?? '',
            ])));
        }

        $user->update($data);

        return response()->json(['message' => __('messages.profile_updated'), 'user' => $user->fresh()]);
    }

    public function updatePassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password:sanctum'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return response()->json(['message' => __('messages.password_updated')]);
    }

    private function presentProperty(Property $property): array
    {
        return [...$property->toArray(), 'images' => $property->getMedia('images')->map(fn ($media) => [
            'id' => $media->id,
            'url' => $media->getUrl(),
            'thumbnail_url' => $media->getUrl(),
        ])->values()];
    }
}
