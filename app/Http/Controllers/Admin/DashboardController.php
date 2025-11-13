<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Employee;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung total user per role
        $totalUsers = User::count();
        
        // Ambil semua role dan hitung jumlah user-nya
        $rolesWithCount = Role::withCount('users')->get();

        // Pisahkan berdasarkan nama role (opsional, jika ingin hardcoded)
        $adminCount = $rolesWithCount->firstWhere('role_name', 'Admin')?->users_count ?? 0;
        $operatorCount = $rolesWithCount->firstWhere('role_name', 'Operator')?->users_count ?? 0;
        $pegawaiCount = Employee::count(); // karena pegawai ada di tabel terpisah

        // Aktivitas terbaru (placeholder — bisa dikembangkan jadi log system)
        $recentActivities = [
            'Admin menambahkan role baru',
            'Operator mengupdate data pegawai',
            'User login dari IP 192.168.1.10',
            'Pegawai dengan NIP 12345 mengajukan permintaan',
        ];

        return view('admin.dashboard', compact(
            'totalUsers',
            'adminCount',
            'operatorCount',
            'pegawaiCount',
            'recentActivities'
        ));
    }
}