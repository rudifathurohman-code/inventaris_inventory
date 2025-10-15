<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class OperatorController extends Controller
{
    public function index()
    {
        // Ambil role_id untuk 'operator'
        $operatorRole = Role::where('role_name', 'operator')->first();
        if (!$operatorRole) {
            return redirect()->back()->with('error', 'Role "operator" tidak ditemukan.');
        }

        // Ambil semua user dengan role operator, termasuk data pegawai
        $operators = User::with('employee')
            ->where('role_id', $operatorRole->role_id)
            ->latest()
            ->get();

        return view('admin.operators.index', compact('operators'));
    }

    public function create()
    {
        // Ambil pegawai yang BELUM punya akun user
        $employees = Employee::whereDoesntHave('user')->get();
        return view('admin.operators.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|exists:employees,employee_id',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $operatorRole = Role::where('role_name', 'operator')->first();
        if (!$operatorRole) {
            return redirect()->back()->with('error', 'Role "operator" tidak tersedia.');
        }

        User::create([
            'employee_id' => $request->employee_id,
            'role_id' => $operatorRole->role_id,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'status' => 1,
        ]);

        return redirect()->route('admin.operators.index')->with('success', 'Akun operator berhasil dibuat.');
    }

    public function destroy(User $user)
    {
        // Hanya hapus akun user, bukan data pegawai
        $user->delete();
        return redirect()->route('admin.operators.index')->with('success', 'Akun operator berhasil dihapus.');
    }

    public function toggleStatus(User $user)
    {
        $user->status = $user->status == 1 ? 0 : 1;
        $user->save();
        return redirect()->back()->with('success', 'Status akun berhasil diperbarui.');
    }
}