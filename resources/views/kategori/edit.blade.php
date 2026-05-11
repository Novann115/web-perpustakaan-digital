@extends('layouts.app')

@section('content')
<div class="premium-table-container" style="max-width: 600px;">
    <h3 style="margin: 0 0 1.5rem 0; color: var(--primary-dark);">Edit Kategori Buku</h3>

    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
        @csrf @method('PUT')
        
        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 600;">Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control" required value="{{ old('nama_kategori', $kategori->nama_kategori) }}">
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 600;">Lokasi Rak (Contoh: C1, Rak 2)</label>
            <input type="text" name="rak" class="form-control" placeholder="Kosongkan jika belum ada" value="{{ old('rak', $kategori->rak) }}">
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <a href="{{ route('kategori.index') }}" class="btn-premium" style="background: #e5e7eb; color: var(--text-muted); text-decoration: none;">Kembali</a>
            <button type="submit" class="btn-premium">Update <i class="fas fa-save"></i></button>
        </div>
    </form>
</div>
@endsection