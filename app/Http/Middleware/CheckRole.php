<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $roles)
    {
        $user = $request->user();

        // Normalize roles and user role to make comparison case-insensitive
        // and ignore non-alphanumeric characters so variants like
        // 'super_admin' match 'superadmin'
        $normalize = fn($s) => preg_replace('/[^a-z0-9]/', '', strtolower(trim((string) $s)));
        $roleList = array_map(fn($r) => $normalize($r), explode(',', $roles));
        $userRole = $normalize($user?->role ?? '');

        // Superadmin can bypass role restrictions for admin and direktur pages.
        if ($userRole === 'superadmin') {
            return $next($request);
        }

        if (! $user || ! in_array($userRole, $roleList, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized.'], 403);
            }

            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}
