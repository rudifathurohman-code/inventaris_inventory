<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class ManageEmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::orderBy('created_at', 'desc')->get();
        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        return view('admin.employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:employees,nip|max:20',
            'nama' => 'required|string|max:255',
            'divisi' => 'required|string|max:100',
            'jabatan' => 'required|string|max:100',
            'email' => 'required|email|unique:employees,email|max:255',
        ]);

        Employee::create([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'divisi' => $request->divisi,
            'jabatan' => $request->jabatan,
            'email' => $request->email,
            'status' => 1, // default aktif
        ]);

        return redirect()->route('admin.employees.index')->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function edit(Employee $employee)
    {
        return view('admin.employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'nip' => 'required|unique:employees,nip,' . $employee->employe_id . ',employe_id|max:20',
            'nama' => 'required|string|max:255',
            'divisi' => 'required|string|max:100',
            'jabatan' => 'required|string|max:100',
            'email' => 'required|email|unique:employees,email,' . $employee->employe_id . ',employe_id|max:255',
        ]);

        $employee->update([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'divisi' => $request->divisi,
            'jabatan' => $request->jabatan,
            'email' => $request->email,
            // status tidak di-update, tetap seperti semula
        ]);

        return redirect()->route('admin.employees.index')->with('success', 'Pegawai berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('admin.employees.index')->with('success', 'Pegawai berhasil dihapus.');
    }
}