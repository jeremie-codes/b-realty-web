<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AgentRepresentationRequest as RepresentationRequest;
use App\Services\RegistrationNotifications;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AgentRepresentationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->role === 'agent') {
            $requests = $user->agentRepresentationRequestsAsAgent()->with('client')->latest()->paginate(20);
        } else {
            abort_unless($user->role === 'client', 403);
            $requests = $user->agentRepresentationRequestsAsClient()->with('agent')->latest()->paginate(20);
        }

        return response()->json($requests->through(fn (RepresentationRequest $item) => $item->makeHidden('admin_notes')));
    }

    public function respond(Request $request, RepresentationRequest $representationRequest, RegistrationNotifications $notifications): JsonResponse
    {
        $agent = $request->user();
        abort_unless($agent->isVerifiedAgent(), 403);
        abort_unless($representationRequest->agent_id === $agent->id, 404);
        abort_unless($representationRequest->status === 'pending_agent', 409, __('messages.representation_request_not_pending'));

        $data = $request->validate(['decision' => ['required', 'in:accept,decline']]);
        $accepted = $data['decision'] === 'accept';
        $representationRequest->update([
            'status' => $accepted ? 'active' : 'declined',
            'agent_confirmed_at' => now(),
        ]);
        $representationRequest->load(['client', 'agent']);
        $notifications->notifyClient($representationRequest);
        $updatedRequest = $representationRequest->fresh(['client', 'agent'])->makeHidden('admin_notes');

        return response()->json([
            'message' => $accepted ? __('messages.representation_request_accepted') : __('messages.representation_request_declined'),
            'data' => $updatedRequest,
        ]);
    }
}
