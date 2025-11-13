<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PegawaiController extends Controller
{
    /**
     * Menampilkan halaman dashboard pegawai
     */
    public function dashboard()
    {
        // Opsional: Ambil data user yang sedang login
        $user = Auth::user();

        // Kirim data ke view jika diperlukan
        return view('pegawai.dashboard', compact('user'));
    }
}