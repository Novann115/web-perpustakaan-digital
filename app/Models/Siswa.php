<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nisn', 
        'nama_siswa', 
        'jenis_kelamin', 
        'kelas', 
        'alamat'
    ];

    /**
     * Relasi: Satu Siswa bisa melakukan banyak Peminjaman
     */
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}