<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // 1. Tabel Kategori Buku
        Schema::create('kategoris', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori');
            $table->timestamps();
        });

        // 2. Tabel Data Siswa
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();
            $table->string('nisn')->unique();
            $table->string('nama_siswa');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('kelas');
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        // 3. Tabel Data Buku
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategoris')->onDelete('cascade');
            $table->string('judul_buku');
            $table->string('penulis');
            $table->string('penerbit');
            $table->year('tahun_terbit');
            $table->integer('stok');
            $table->timestamps();
        });

        // 4. Tabel Peminjaman & Pengembalian (Digabung untuk efisiensi)
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas');
            $table->foreignId('buku_id')->constrained('bukus');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali'); // Deadline
            $table->date('tanggal_dikembalikan')->nullable(); // Realita kembali
            $table->integer('denda')->default(0);
            $table->enum('status', ['dipinjam', 'dikembalikan', 'terlambat'])->default('dipinjam');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('peminjamans');
        Schema::dropIfExists('bukus');
        Schema::dropIfExists('siswas');
        Schema::dropIfExists('kategoris');
    }
};