<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController
{
    public function create(): Response|RedirectResponse
    {
        if (Auth::check()) {
            if (Auth::user()?->hasRole(User::ROLE_KOORDINATOR_WILAYAH)) {
                return to_route('admin.anggota.index');
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        return Inertia::render('Auth/Login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['sometimes', 'boolean'],
        ]);

        if (! Auth::attempt(
            [
                'email' => $credentials['email'],
                'password' => $credentials['password'],
            ],
            $request->boolean('remember'),
        )) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        if (! Auth::user()->is_active) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => 'Akun ini telah dinonaktifkan. Hubungi administrator.',
            ]);
        }

        $request->session()->regenerate();

        if (Auth::user()->must_change_password) {
            return to_route('admin.pengaturan.akun.edit');
        }

        if (Auth::user()?->hasRole(User::ROLE_KOORDINATOR_WILAYAH)) {
            return to_route('admin.anggota.index');
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
