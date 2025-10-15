<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Cek apakah user sudah login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Ambil role user
        $userRole = auth()->user()->role?->role_name;

        // Jika role tidak sesuai
        if (!in_array($userRole, $roles)) {
            // Redirect ke dashboard sesuai role
            if ($userRole === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($userRole === 'operator') {
                return redirect()->route('operator.dashboard');
            } else {
                return redirect()->route('pegawai.dashboard');
            }
        }

        return $next($request);
    }
}