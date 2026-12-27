<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AgentRepresentationRequest;
use App\Services\RegistrationNotifications;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgentRepresentationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->role === 'agent') {
            $requests = $user->agentRepresentationRequestsAsAgent()
                ->with('client')
                ->latest()
                ->paginate(15);

            return view('account.agent-representation', [
                'requests' => $requests,
                'agentView' => true,
                'canRespond' => $user->isVerifiedAgent(),
            ]);
        }

        abort_unless($user->role === 'client', 404);

        $requests = $user->agentRepresentationRequestsAsClient()
            ->with('agent')
            ->latest()
            ->paginate(15);

        return view('account.agent-representation', ['requests' => $requests, 'agentView' => false, 'canRespond' => false]);
    }

    public function respond(
        Request $request,
        string $locale,
        string $representationRequest,
        RegistrationNotifications $notifications,
    ): RedirectResponse {
        $representationRequest = AgentRepresentationRequest::findOrFail((int) $representationRequest);
        abort_unless($request->user()->isVerifiedAgent(), 403);
        abort_unless($representationRequest->agent_id === $request->user()->id, 404);
        abort_unless($representationRequest->status === 'pending_agent', 409);

        $data = $request->validate(['decision' => ['required', 'in:accept,decline']]);
        $accepted = $data['decision'] === 'accept';
        $representationRequest->update([
            'status' => $accepted ? 'active' : 'declined',
            'agent_confirmed_at' => now(),
        ]);

        $notifications->notifyClient($representationRequest->fresh(['client']));

        return back()->with('status', $accepted
            ? (app()->getLocale() === 'en' ? 'The representation request is now active.' : 'La demande de rattachement est maintenant active.')
            : (app()->getLocale() === 'en' ? 'The representation request was declined.' : 'La demande de rattachement a été refusée.'));
    }
}
