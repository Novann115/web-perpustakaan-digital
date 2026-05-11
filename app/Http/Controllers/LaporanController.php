<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function denda()
    {
        // Ambil data peminjaman yang memiliki denda > 0
        $laporanDenda = Peminjaman::with(['siswa', 'buku'])
                        ->where('denda', '>', 0)
                        ->latest()
                        ->get();

        // Hitung total seluruh denda
        $totalPemasukanDenda = $laporanDenda->sum('denda');

        return view('laporan.denda', compact('laporanDenda', 'totalPemasukanDenda'));
    }
}