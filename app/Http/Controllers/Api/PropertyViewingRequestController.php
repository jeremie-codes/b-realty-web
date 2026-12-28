<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyViewingRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PropertyViewingRequestController extends Controller
{
    public function clientIndex(Request $request): JsonResponse
    {
        $this->ensureRole($request, 'client');

        return response()->json(
            $request->user()->viewingRequestsAsClient()
                ->with(['property:id,title,city,neighborhood', 'agent:id,name,phone'])
                ->latest()->paginate(20),
        );
    }

    public function show(Request $request, PropertyViewingRequest $propertyViewingRequest): JsonResponse
    {
        $user = $request->user();
        abort_unless(
            ($user->role === 'client' && $propertyViewingRequest->client_id === $user->id)
            || ($user->isVerifiedAgent() && $propertyViewingRequest->agent_id === $user->id),
            404,
        );

        return response()->json(['data' => $propertyViewingRequest->load([
            'property.features', 'property.media', 'client:id,name,phone', 'agent:id,name,phone',
        ])]);
    }

    public function store(Request $request, Property $property): JsonResponse
    {
        $client = $this->ensureRole($request, 'client');
        abort_unless($property->published, 404);

        $agent = $property->agent;
        abort_unless($agent?->isVerifiedAgent(), 422, __('messages.viewing_agent_unavailable'));

        $data = $request->validate([
            'preferred_at' => ['required', 'date', 'after:now'],
            'message' => ['nullable', 'string', 'max:3000'],
        ]);

        $viewingRequest = PropertyViewingRequest::create([
            ...$data,
            'property_id' => $property->id,
            'client_id' => $client->id,
            'agent_id' => $agent->id,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => __('messages.viewing_request_sent'),
            'data' => $viewingRequest->load(['property:id,title,city,neighborhood', 'agent:id,name,phone']),
        ], 201);
    }

    public function cancel(Request $request, PropertyViewingRequest $propertyViewingRequest): JsonResponse
    {
        $client = $this->ensureRole($request, 'client');
        abort_unless($propertyViewingRequest->client_id === $client->id, 404);
        abort_unless($propertyViewingRequest->status === 'pending', 409, __('messages.viewing_request_not_pending'));

        $propertyViewingRequest->update(['status' => 'cancelled']);

        return response()->json(['message' => __('messages.viewing_request_cancelled')]);
    }

    public function agentIndex(Request $request): JsonResponse
    {
        $agent = $this->ensureRole($request, 'agent');

        return response()->json(
            $agent->viewingRequestsAsAgent()
                ->with(['property:id,title,city,neighborhood', 'client:id,name,phone'])
                ->latest()->paginate(20),
        );
    }

    public function updateStatus(Request $request, PropertyViewingRequest $propertyViewingRequest): JsonResponse
    {
        $agent = $this->ensureRole($request, 'agent');
        abort_unless($propertyViewingRequest->agent_id === $agent->id, 404);
        abort_unless($propertyViewingRequest->status === 'pending', 409, __('messages.viewing_request_not_pending'));

        $data = $request->validate([
            'status' => ['required', Rule::in(['confirmed', 'declined'])],
            'agent_response' => ['nullable', 'string', 'max:3000'],
        ]);

        $propertyViewingRequest->update($data);

        return response()->json([
            'message' => __('messages.viewing_request_updated'),
            'data' => $propertyViewingRequest->fresh()->load(['property:id,title,city,neighborhood', 'client:id,name,phone']),
        ]);
    }

    private function ensureRole(Request $request, string $role)
    {
        $user = $request->user();
        abort_unless($user && $user->role === $role && $user->status === 'active', 403);
        if ($role === 'agent') {
            abort_unless($user->isVerifiedAgent(), 403);
        }

        return $user;
    }
}
