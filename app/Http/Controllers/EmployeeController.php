<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    // Tampilkan form tambah karyawan
    public function create()
    {
        return view('Auth.employee-form');
    }

    // Simpan data karyawan ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|unique:employees,nip',
            'nama' => 'required|string|max:255',
            'divisi' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'status' => 'required|in:aktif,non-aktif',
        ]);

        // ✅ Simpan dan ambil instance employee yang baru dibuat
        $employee = Employee::create($validated);

        // ✅ Simpan employee_id ke session
        session(['employee_id' => $employee->employee_id]);

        // ✅ Redirect ke halaman register
        return redirect()->route('register');
    }
}