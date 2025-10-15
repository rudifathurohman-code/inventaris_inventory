<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployeeRegistrationController extends Controller
{
    public function showForm()
    {
        return view('auth.employee-form');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nip' => 'required|unique:employees',
            'nama' => 'required',
            'divisi' => 'required',
            'jabatan' => 'required',
            'email' => 'required|email|unique:employees',
            'status' => 'required|in:aktif,tidak aktif',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Simpan ke tabel employees
        $employee = Employee::create($request->all());

        // Simpan employee_id ke session (untuk digunakan di register)
        session(['pending_employee_id' => $employee->employee_id]);

        // Redirect ke halaman register
        return redirect()->route('user.register.form')->with('success', 'Data pegawai berhasil disimpan. Silakan daftar akun.');
    }
}