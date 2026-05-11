<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // Menampilkan Form Tambah Buku
    public function create()
    {
        $kategori = Kategori::all(); // Mengambil semua kategori untuk dropdown
        return view('buku.create', compact('kategori'));
    }

    // Menyimpan Data ke Database
    public function store(Request $request)
    {
        $request->validate([
            'judul_buku' => 'required',
            'kategori_id' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

        Buku::create($request->all());

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }
}