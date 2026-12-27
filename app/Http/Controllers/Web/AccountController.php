<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyViewingRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function viewingRequests(Request $request): View
    {
        abort_unless($request->user()->isVerifiedAgent(), 404);

        $requests = $request->user()->viewingRequestsAsAgent()
            ->with(['client', 'property'])
            ->latest('preferred_at')
            ->paginate(12);

        return view('account.viewing-requests', compact('requests'));
    }

    public function viewingRequest(Request $request, string $locale, PropertyViewingRequest $viewingRequest): View
    {
        abort_unless(
            $request->user()->isVerifiedAgent()
            && $viewingRequest->agent_id === $request->user()->id,
            404,
        );

        $viewingRequest->load(['client', 'property.features', 'property.media', 'agent']);

        return view('account.viewing-request', compact('viewingRequest'));
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $properties = $user->role === 'agent'
            ? $user->assignedProperties()
            : $user->ownedProperties();

        $propertyCount = $properties->count();
        $recentProperties = $properties->with(['features', 'media'])
            ->withExists([
                'favorites as is_favorite' => fn ($favorites) => $favorites->where('user_id', $user->id),
            ])
            ->latest()
            ->paginate(3);
        $pendingVisits = $user->role === 'agent'
            ? $user->viewingRequestsAsAgent()->where('status', 'pending')->count()
            : $user->viewingRequestsAsClient()->where('status', 'pending')->count();

        return view('account.index', [
            'user' => $user,
            'propertyCount' => $propertyCount,
            'pendingVisits' => $pendingVisits,
            'favoriteCount' => $user->favorites()->count(),
            'financingCount' => $user->financingApplications()->count(),
            'recentProperties' => $recentProperties,
        ]);
    }

    public function favorites(Request $request): View
    {
        $favorites = $request->user()->favorites()
            ->whereHas('property', fn ($query) => $query->where('published', true))
            ->with(['property.features', 'property.media'])
            ->latest()
            ->paginate(9);

        return view('account.favorite', compact('favorites'));
    }

    public function profile(Request $request): View
    {
        return view('account.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'first_name' => ['nullable', 'string', 'max:100'],
            'post_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'language' => ['required', Rule::in(['fr', 'en'])],
            'professional_id' => [$user->role === 'agent' ? 'nullable' : 'prohibited', 'string', 'max:100', Rule::unique('users', 'professional_id')->ignore($user->id)],
        ]);

        if (filled($data['first_name'] ?? null) || filled($data['post_name'] ?? null) || filled($data['last_name'] ?? null)) {
            $data['name'] = implode(' ', array_filter([
                trim($data['first_name'] ?? ''),
                trim($data['post_name'] ?? ''),
                trim($data['last_name'] ?? ''),
            ]));
        }

        $user->update($data);

        return redirect()->route('account.profile', ['locale' => $data['language']])
            ->with('status', $data['language'] === 'en' ? 'Your profile has been updated.' : 'Votre profil a été mis à jour.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $locale = app()->getLocale();
        $data = $request->validate([
            'current_password' => ['required', 'current_password:web'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return redirect()->route('account.profile', ['locale' => $locale])
            ->with('status', $locale === 'en' ? 'Your password has been changed.' : 'Votre mot de passe a été modifié.');
    }

    public function removeFavorite(Request $request, string $locale, Property $property): RedirectResponse
    {
        $request->user()->favorites()->where('property_id', $property->id)->delete();

        return back()->with('status', app()->getLocale() === 'en' ? 'Property removed from favorites.' : 'Bien retiré de vos favoris.');
    }

    public function addFavorite(Request $request, string $locale, Property $property): RedirectResponse
    {
        $request->user()->favorites()->firstOrCreate(['property_id' => $property->id]);

        return back()->with('status', app()->getLocale() === 'en' ? 'Property added to favorites.' : 'Bien ajouté à vos favoris.');
    }
}
