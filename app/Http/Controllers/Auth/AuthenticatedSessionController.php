<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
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

        $rateLimitKey = $this->loginRateLimitKey($credentials['email'], $request);

        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi salah.',
            ]);
        }

        if (! Auth::attempt(
            [
                'email' => $credentials['email'],
                'password' => $credentials['password'],
                'is_active' => true,
            ],
            $request->boolean('remember'),
        )) {
            RateLimiter::hit($rateLimitKey, 900);
            Log::notice('Gagal masuk ke panel admin.', [
                'email_hash' => hash_hmac(
                    'sha256',
                    mb_strtolower(trim($credentials['email'])),
                    (string) config('app.key'),
                ),
                'ip' => $request->ip(),
            ]);

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi salah.',
            ]);
        }

        RateLimiter::clear($rateLimitKey);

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

    private function loginRateLimitKey(string $email, Request $request): string
    {
        return 'login:'.hash('sha256', mb_strtolower(trim($email)).'|'.$request->ip());
    }
}
