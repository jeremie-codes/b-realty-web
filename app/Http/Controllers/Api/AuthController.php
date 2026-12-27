<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\RegistrationNotifications;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function register(Request $request, RegistrationNotifications $notifications): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'professional_id' => ['nullable', 'string', 'max:100', 'unique:users,professional_id'],
            'language' => ['sometimes', Rule::in(['fr', 'en'])],
            'role' => ['sometimes', Rule::in(['client', 'agent'])],
        ]);

        $user = DB::transaction(fn (): User => User::create([
            ...$data,
            'role' => $data['role'] ?? 'client',
            'language' => $data['language'] ?? 'fr',
            'status' => 'active',
            'agent_verification_status' => ($data['role'] ?? 'client') === 'agent' ? 'pending' : null,
        ]));

        $notifications->notifyAdmin($user);

        $token = $user->createToken($request->string('device_name')->value() ?: 'expo-mobile')->plainTextToken;

        return response()->json(['message' => __('messages.account_created'), 'user' => $user, 'token' => $token], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'language' => ['sometimes', Rule::in(['fr', 'en'])],
            'device_name' => ['sometimes', 'string', 'max:100'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => __('messages.invalid_credentials')], 422);
        }

        if ($user->status !== 'active') {
            return response()->json(['message' => __('messages.inactive_account')], 403);
        }

        if (isset($data['language'])) {
            $user->update(['language' => $data['language']]);
        }

        $token = $user->createToken($data['device_name'] ?? 'expo-mobile')->plainTextToken;

        return response()->json(['message' => __('messages.signed_in'), 'user' => $user->fresh(), 'token' => $token]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['user' => $request->user()]);
    }

    public function updateLanguage(Request $request): JsonResponse
    {
        $data = $request->validate(['language' => ['required', Rule::in(['fr', 'en'])]]);
        $request->user()->update($data);

        return response()->json(['user' => $request->user()->fresh()]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => __('messages.signed_out')]);
    }
}
