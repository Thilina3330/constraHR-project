<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Only the configured Admin account has unrestricted access
        if ($user->isAdmin()) {
            return $next($request);
        }

        if (!$user->isApproved()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Your account is pending Admin approval.');
        }

        $userRole = strtolower(trim($user->roleName()));
        $allowed = array_map(fn (string $role) => strtolower(trim($role)), $roles);

        if (!in_array($userRole, $allowed, true)) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
