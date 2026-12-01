<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePanelAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return to_route('login')->withErrors(['email' => 'Akun ini telah dinonaktifkan. Hubungi administrator.']);
        }

        if ($user->must_change_password && ! in_array($request->route()?->getName(), ['admin.pengaturan.akun.edit', 'admin.pengaturan.akun.update', 'logout'], true)) {
            return to_route('admin.pengaturan.akun.edit');
        }

        return $next($request);
    }
}
