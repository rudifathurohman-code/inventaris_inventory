<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // Pastikan $user bukan null dan role-nya valid
        if (!$user || !in_array($user->role, $roles)) { // 🔥 Gunakan ->role, BUKAN ['role']
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}