<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WebAuthController extends Controller
{
    public function show(): RedirectResponse
    {
        return redirect()->route('home')->with('auth_modal', 'modalLogin');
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

        return redirect()->intended(route('properties.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}