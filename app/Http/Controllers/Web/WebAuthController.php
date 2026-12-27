<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AgentRepresentationRequest;
use App\Models\User;
use App\Services\RegistrationNotifications;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WebAuthController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function showRegistration(Request $request): View
    {
        $selectedAgent = User::query()
            ->whereKey(old('agent_id'))
            ->where('role', 'agent')
            ->where('status', 'active')
            ->where('agent_verification_status', 'verified')
            ->first();

        return view('auth.register', [
            'selectedAgent' => $selectedAgent,
            'invitationCode' => old('invitation_code', $request->query('invitation')),
        ]);
    }

    public function searchAgents(Request $request): JsonResponse
    {
        $data = $request->validate(['q' => ['required', 'string', 'min:2', 'max:100']]);
        $term = trim($data['q']);

        $agents = User::query()
            ->where('role', 'agent')
            ->where('status', 'active')
            ->where('agent_verification_status', 'verified')
            ->where(function (Builder $query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where('name', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('professional_id', 'like', $like);
            })
            ->orderBy('name')
            ->limit(12)
            ->get(['id', 'name', 'phone', 'professional_id']);

        return response()->json(['agents' => $agents]);
    }

    public function register(Request $request, RegistrationNotifications $notifications): RedirectResponse
    {
        $accountType = $request->input('account_type');
        $representationChoice = $request->input('representative_choice');
        $data = $request->validate([
            'account_type' => ['required', Rule::in(['client', 'agent'])],
            'first_name' => ['required', 'string', 'max:100'],
            'post_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30', 'unique:users,phone'],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
            'privacy_accepted' => ['accepted'],
            'professional_id' => ['nullable', 'string', 'max:100', 'unique:users,professional_id'],
            'client_intentions' => [Rule::requiredIf($accountType === 'client'), 'nullable', 'array', 'min:1'],
            'client_intentions.*' => ['string', Rule::in(['buy_rent', 'sell_rent'])],
            'representative_choice' => [Rule::requiredIf($accountType === 'client'), 'nullable', Rule::in(['existing_agent', 'invite_agent', 'platform_match'])],
            'agent_id' => [Rule::requiredIf($accountType === 'client' && $representationChoice === 'existing_agent'), 'nullable', 'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query
                    ->where('role', 'agent')->where('status', 'active')->where('agent_verification_status', 'verified'))],
            'invited_name' => [Rule::requiredIf($accountType === 'client' && $representationChoice === 'invite_agent'), 'nullable', 'string', 'max:255'],
            'invited_phone' => [Rule::requiredIf($accountType === 'client' && $representationChoice === 'invite_agent'), 'nullable', 'string', 'max:30'],
            'invited_email' => ['nullable', 'email', 'max:255'],
            'invitation_code' => ['nullable', 'string', 'size:64'],
        ]);

        $invitation = null;
        if ($accountType === 'agent' && filled($data['invitation_code'] ?? null)) {
            $invitation = AgentRepresentationRequest::query()
                ->where('request_type', 'invitation')
                ->where('status', 'pending_invitation')
                ->where('invite_code', $data['invitation_code'])
                ->where(function (Builder $query) use ($data): void {
                    $query->whereRaw('LOWER(invited_email) = ?', [mb_strtolower($data['email'])])
                        ->orWhere('invited_phone', $data['phone']);
                })
                ->first();

            if (! $invitation) {
                throw ValidationException::withMessages([
                    'invitation_code' => app()->getLocale() === 'en'
                        ? 'This invitation does not match the email address or phone number you entered.'
                        : 'Cette invitation ne correspond pas à l’adresse e-mail ou au numéro de téléphone indiqué.',
                ]);
            }
        }

        $user = DB::transaction(function () use ($data, $accountType, $invitation): User {
            $name = implode(' ', array_filter([
                trim($data['first_name']),
                filled($data['post_name'] ?? null) ? trim($data['post_name']) : null,
                trim($data['last_name']),
            ]));

            $user = User::create([
                'name' => $name,
                'first_name' => trim($data['first_name']),
                'post_name' => filled($data['post_name'] ?? null) ? trim($data['post_name']) : null,
                'last_name' => trim($data['last_name']),
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'role' => $accountType,
                'status' => 'active',
                'language' => app()->getLocale(),
                'professional_id' => $accountType === 'agent' ? (($data['professional_id'] ?? null) ?: null) : null,
                'agent_verification_status' => $accountType === 'agent' ? 'pending' : null,
                'client_intentions' => $accountType === 'client' ? array_values(array_unique($data['client_intentions'])) : null,
                'privacy_policy_accepted_at' => now(),
            ]);

            if ($invitation) {
                $invitation->update([
                    'agent_id' => $user->id,
                    'status' => 'pending_agent',
                ]);

                return $user;
            }

            if ($accountType !== 'client') {
                return $user;
            }

            $choice = $data['representative_choice'];
            $agent = $choice === 'existing_agent' ? User::findOrFail($data['agent_id']) : null;
            $type = match ($choice) {
                'existing_agent' => 'existing_agent',
                'invite_agent' => 'invitation',
                default => 'platform_match',
            };
            $status = match ($choice) {
                'existing_agent' => 'pending_agent',
                'invite_agent' => 'pending_invitation',
                default => 'pending_assignment',
            };

            $user->agentRepresentationRequestsAsClient()->create([
                'request_type' => $type,
                'status' => $status,
                'agent_id' => $agent?->id,
                'client_name' => $user->name,
                'client_email' => $user->email,
                'client_phone' => $user->phone,
                'invited_name' => $choice === 'invite_agent' ? $data['invited_name'] : null,
                'invited_phone' => $choice === 'invite_agent' ? $data['invited_phone'] : null,
                'invited_email' => $choice === 'invite_agent' ? ($data['invited_email'] ?? null) : null,
                'invite_code' => $choice === 'invite_agent' ? Str::random(64) : null,
                'client_confirmed_at' => now(),
            ]);

            return $user;
        });

        $representationRequest = $user->agentRepresentationRequestsAsClient()->latest()->first()
            ?? $user->agentRepresentationRequestsAsAgent()->latest()->first();

        Auth::login($user);
        $request->session()->regenerate();

        $notifications->notifyAdmin($user, $representationRequest);
        if ($representationRequest && in_array($representationRequest->request_type, ['existing_agent', 'invitation'], true)) {
            $notifications->notifyAgent($representationRequest);
        }

        $message = $accountType === 'agent'
            ? (app()->getLocale() === 'en'
                ? 'Your account has been created. Your agent profile is pending administrative verification.'
                : 'Votre compte est créé. Votre profil d’agent est en attente de vérification par l’administration.')
            : (app()->getLocale() === 'en' ? 'Your account has been created.' : 'Votre compte a été créé.');

        return redirect()->route('account.index')->with('status', $message);
    }

    public function privacy(): View
    {
        return view('legal.privacy');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['sometimes', 'boolean'],
        ]);

        $remember = (bool) ($credentials['remember'] ?? false);
        unset($credentials['remember']);

        if (! Auth::attempt($credentials, $remember)) {
            return back()->withErrors(['email' => 'Adresse e-mail ou mot de passe incorrect.'])
                ->onlyInput('email')->with('auth_modal', 'modalLogin');
        }

        $request->session()->regenerate();
        $user = $request->user();

        if (! in_array($user->role, ['client', 'agent'], true) || $user->status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('home')->withErrors(['email' => 'Ce compte ne peut pas se connecter au site web.'])
                ->with('auth_modal', 'modalLogin');
        }

        return redirect()->intended(route('account.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
