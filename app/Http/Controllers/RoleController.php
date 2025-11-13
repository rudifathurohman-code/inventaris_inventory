<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        return view('admin.roles.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'role_name' => 'required|unique:roles,role_name|max:255',
        'desc' => 'nullable|string|max:1000', // opsional, maks 1000 karakter
    ]);

    Role::create($request->only(['role_name', 'desc']));

    return redirect()->route('admin.roles.index')->with('success', 'Role berhasil ditambahkan.');
}

    public function edit(Role $role)
    {
        return view('admin.roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
{
    $request->validate([
        'role_name' => 'required|unique:roles,role_name,' . $role->role_id . ',role_id|max:255',
        'desc' => 'nullable|string|max:1000',
    ]);

    $role->update($request->only(['role_name', 'desc']));

    return redirect()->route('admin.roles.index')->with('success', 'Role berhasil diperbarui.');
}

    public function destroy(Role $role)
    {
        if ($role->users()->exists()) {
            return redirect()->route('admin.roles.index')->with('error', 'Tidak dapat menghapus role yang sedang digunakan.');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')->with('success', 'Role berhasil dihapus.');
    }
}