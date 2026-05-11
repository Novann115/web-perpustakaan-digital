<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Models\Buku;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['siswa', 'buku'])->latest()->get();
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $siswas = Siswa::all();
        $bukus = Buku::where('stok', '>', 0)->get(); // Hanya buku yang ada stoknya
        return view('peminjaman.create', compact('siswas', 'bukus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'buku_id' => 'required',
            'tanggal_pinjam' => 'required|date',
        ]);

        // Hitung tanggal kembali otomatis (misal: 7 hari setelah pinjam)
        $tanggal_kembali = date('Y-m-d', strtotime($request->tanggal_pinjam . ' + 7 days'));

        Peminjaman::create([
            'siswa_id' => $request->siswa_id,
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $tanggal_kembali,
            'status' => 'dipinjam',
        ]);

        // Kurangi stok buku
        $buku = Buku::find($request->buku_id);
        $buku->decrement('stok');

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat!');
    }
}