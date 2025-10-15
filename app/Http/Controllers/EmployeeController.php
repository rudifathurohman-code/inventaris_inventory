<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::latest()->get();
        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        return view('admin.employees.create');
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

        Employee::create($request->all());

        return redirect()->route('admin.employees.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    public function show(Employee $employee)
    {
        return view('admin.employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        return view('admin.employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validator = Validator::make($request->all(), [
            'nip' => 'required|unique:employees,nip,' . $employee->employee_id . ',employee_id',
            'nama' => 'required',
            'divisi' => 'required',
            'jabatan' => 'required',
            'email' => 'required|email|unique:employees,email,' . $employee->employee_id . ',employee_id',
            'status' => 'required|in:aktif,tidak aktif',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $employee->update($request->all());

        return redirect()->route('admin.employees.index')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        // Opsional: cek apakah pegawai punya akun user
        if ($employee->user) {
            return redirect()->back()->with('error', 'Tidak bisa menghapus pegawai yang sudah memiliki akun user.');
        }

        $employee->delete();
        return redirect()->route('admin.employees.index')->with('success', 'Data pegawai berhasil dihapus.');
    }
}