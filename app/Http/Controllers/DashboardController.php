<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Siswa;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalSiswa = Siswa::count();
        $peminjamanAktif = Peminjaman::where('status', 'dipinjam')->count();
        $totalDenda = Peminjaman::sum('denda');
        
        // Mengambil 5 aktivitas terbaru
        $aktivitas = Peminjaman::with(['siswa', 'buku'])
                    ->latest()
                    ->take(5)
                    ->get();

        return view('dashboard', compact('totalBuku', 'totalSiswa', 'peminjamanAktif', 'totalDenda', 'aktivitas'));
    }
}