<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();

        // Validasi user, password, dan status
        if (!$user || !Hash::check($request->password, $user->password) || $user->status != 1) {
            return back()->withErrors(['username' => 'Username atau password salah.']);
        }

        auth()->login($user);

        // 🔑 Redirect berdasarkan role_name (pastikan sesuai dengan data di database)
      // Redirect berdasarkan role_name
$role = $user->role?->role_name ?? 'unknown'; // ⚠️ Jika null, isi default

switch ($role) {
    case 'admin':
        return redirect()->route('admin.dashboard');
    case 'operator':
        return redirect()->route('operator.dashboard');
    case 'pegawai':
        return redirect()->route('pegawai.dashboard');
    default:
        return redirect()->route('pegawai.dashboard'); // fallback
}
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

}