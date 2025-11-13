<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index()
    {
        $users = User::with('role')->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username'    => 'required|string|max:255|unique:users,username',
            'password'    => 'required|string|min:6',
            'role_id'     => 'required|exists:roles,role_id',
            'desc'        => 'nullable|string|max:1000',
        ]);

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role_id'  => $request->role_id,
            'desc'     => $request->desc,
            'status'   => 'active',
        ]);

        return redirect()->route('admin.users.index')
                         ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'username'    => 'required|string|max:255|unique:users,username,' . $user->id,
            'role_id'     => 'required|exists:roles,role_id',
            'desc'        => 'nullable|string|max:1000',
            // Password opsional
            'password'    => 'nullable|string|min:6',
        ]);

        $data = [
            'username' => $request->username,
            'role_id'  => $request->role_id,
            'desc'     => $request->desc,
        ];

        // Update password hanya jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
                         ->with('success', 'Pengguna berhasil diperbarui.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        // Cegah hapus diri sendiri
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }

        // Opsional: cegah hapus satu-satunya admin
        if ($user->role_id === 1) {
            $adminCount = User::where('role_id', 1)->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Tidak dapat menghapus satu-satunya pengguna dengan role Admin.');
            }
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}