<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    // Menentukan kolom mana saja yang boleh diisi
    protected $fillable = [
        'kategori_id', 
        'judul_buku', 
        'penulis', 
        'penerbit', 
        'tahun_terbit', 
        'stok'
    ];

    /**
     * Relasi: Satu Buku dimiliki oleh satu Kategori
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Relasi: Satu Buku bisa ada di banyak transaksi Peminjaman
     */
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}