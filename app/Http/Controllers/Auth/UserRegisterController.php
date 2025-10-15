<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserRegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:8|confirmed',
        ]);

      

        User::create([
            'employee_id' => null,
            
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'status' => 1,
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil!');
    }
}