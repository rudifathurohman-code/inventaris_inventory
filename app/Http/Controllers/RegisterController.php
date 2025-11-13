<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function create()
    {
        // Pastikan employee_id ada di session
        if (!session()->has('employee_id')) {
            return redirect()->route('employee.create')->with('error', 'Isi data karyawan dulu!');
        }

        return view('Auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6|confirmed',
        ]);

        $employeeId = session('employee_id');

        User::create([
            'employee_id' => $employeeId,
            'role_id'     => 3, // default role: operator
            'username'    => $request->username,
            'password'    => Hash::make($request->password),
           
        ]);

        session()->forget('employee_id'); // bersihkan session

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat!');
    }
}