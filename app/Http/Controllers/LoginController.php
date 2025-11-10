<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('Auth.login');
    }

    public function login(Request $request)
    {
        // ✅ Validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // ✅ Coba login
        if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
            $request->session()->regenerate();
            $user = Auth::user();

            // ✅ Ambil nama role dari relasi role
            $roleName = $user->role->role_name ?? null;

            // ✅ Redirect manual berdasarkan role_name (tanpa middleware)
            switch ($roleName) {
                case 'Admin':
                    return redirect()->intended(route('admin.dashboard'));
                case 'Operator':
                    return redirect()->intended(route('operator.dashboard'));
                case 'pegawai':
                    return redirect()->intended(route('pegawai.dashboard'));
                default:
                    // Jika role tidak dikenali
                    Auth::logout();
                    return redirect()->route('login')->withErrors([
                        'username' => 'Role tidak dikenali, hubungi administrator.',
                    ]);
            }
        }

        // ❌ Gagal login
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
