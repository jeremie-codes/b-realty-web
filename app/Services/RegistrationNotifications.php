<?php

namespace App\Services;

use App\Models\AgentRepresentationRequest;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class RegistrationNotifications
{
    public function notifyAdmin(User $user, ?AgentRepresentationRequest $request = null): void
    {
        $recipient = config('b-realty.admin.email');
        if (! filled($recipient)) {
            Log::warning('Registration notification not sent: admin email is not configured.', ['user_id' => $user->id]);

            return;
        }

        $lines = [
            'A new B-Realty account was created.',
            'Role: '.$user->role,
            'Name: '.$user->name,
            'Email: '.$user->email,
            'Phone: '.($user->phone ?: '—'),
        ];

        if ($user->role === 'agent') {
            $lines[] = 'Agent verification: '.$user->agent_verification_status;
            $lines[] = 'Professional ID: '.($user->professional_id ?: '—');
        } else {
            $lines[] = 'Client intentions: '.implode(', ', $user->client_intentions ?? []);
        }

        if ($request) {
            $lines[] = 'Representation request: '.$request->request_type;
            $lines[] = 'Request status: '.$request->status;
            if ($request->agent) {
                $lines[] = 'Selected agent: '.$request->agent->name.' ('.$request->agent->email.')';
            }
            if ($request->request_type === 'platform_match') {
                $lines[] = 'Action requested: assign a verified agent from the Filament admin panel.';
            }
        }

        $this->send($recipient, 'New B-Realty registration: '.$user->name, implode("\n", $lines), [
            'user_id' => $user->id,
            'representation_request_id' => $request?->id,
        ]);
    }

    public function notifyAgent(AgentRepresentationRequest $request): void
    {
        $agent = $request->agent;
        if (! $agent) {
            if ($request->request_type !== 'invitation' || ! filled($request->invited_email)) {
                return;
            }

            $locale = $request->client?->language ?? app()->getLocale();
            $url = route('register', ['locale' => $locale, 'invitation' => $request->invite_code]);
            $body = "A B-Realty client has invited you to join the platform.\n\n"
                .'Client: '.$request->client_name."\n"
                .'Invitation code: '.$request->invite_code."\n"
                .'Create an agent account and use this invitation link: '.$url."\n\n"
                .'The connection will only become active after you accept it.';

            $this->send($request->invited_email, 'B-Realty invitation to join the platform', $body, [
                'representation_request_id' => $request->id,
            ]);

            return;
        }

        $locale = $agent->language ?: 'fr';
        $url = route('account.agent-representation.index', ['locale' => $locale]);
        $body = "A client has requested to connect with you on B-Realty.\n\n"
            .'Client: '.$request->client_name."\n"
            .'Email: '.$request->client_email."\n"
            .'Phone: '.($request->client_phone ?: '—')."\n\n"
            .'Review and accept or decline the request in your account: '.$url;

        $this->send($agent->email, 'New B-Realty representation request', $body, [
            'representation_request_id' => $request->id,
            'agent_id' => $agent->id,
        ]);
    }

    public function notifyClient(AgentRepresentationRequest $request): void
    {
        $client = $request->client;
        if (! $client) {
            return;
        }

        $accepted = $request->status === 'active';
        $body = $accepted
            ? 'The agent accepted your B-Realty representation request. The connection is now active.'
            : 'The agent declined your B-Realty representation request. You can submit another request from your account.';
        $this->send($client->email, $accepted ? 'Your B-Realty agent request was accepted' : 'Update on your B-Realty agent request', $body, [
            'representation_request_id' => $request->id,
            'client_id' => $client->id,
        ]);
    }

    private function send(string $recipient, string $subject, string $body, array $context): void
    {
        try {
            Mail::raw($body, fn ($message) => $message->to($recipient)->subject($subject));
        } catch (Throwable $exception) {
            Log::error('B-Realty registration email could not be sent.', [
                ...$context,
                'recipient' => $recipient,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
