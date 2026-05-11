@extends('layouts.app')

@section('content')
<div class="premium-table-container" style="max-width: 600px;">
    <h3 style="margin: 0 0 1.5rem 0; color: var(--primary-dark);">Edit Buku</h3>

    <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        
        <div style="margin-bottom: 1rem;">
            <label class="form-label" style="display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 600;">Judul Buku</label>
            <input type="text" name="judul" class="form-control" required value="{{ old('judul', $buku->judul) }}">
        </div>

        <div style="margin-bottom: 1rem;">
            <label class="form-label" style="display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 600;">Kategori</label>
            <select name="kategori_id" class="form-control" required style="background: white;">
                @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ $buku->kategori_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 1rem;">
            <label class="form-label" style="display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 600;">Pengarang</label>
            <input type="text" name="penulis" class="form-control" required value="{{ old('penulis', $buku->pengarang) }}">
        </div>

        <div style="margin-bottom: 1rem;">
            <label class="form-label" style="display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 600;">Penerbit</label>
            <input type="text" name="penerbit" class="form-control" required value="{{ old('penerbit', $buku->penerbit) }}">
        </div>

        <div style="display: flex; gap: 1rem;">
            <div style="margin-bottom: 1rem; width: 100%;">
                <label class="form-label" style="display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 600;">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" class="form-control" required value="{{ old('tahun_terbit', $buku->tahun_terbit) }}">
            </div>
            <div style="margin-bottom: 1rem; width: 100%;">
                <label class="form-label" style="display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 600;">Stok Tersedia</label>
                <input type="number" min="0" name="stok" class="form-control" required value="{{ old('stok', $buku->stok) }}">
            </div>
        </div>



        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <a href="{{ route('buku.index') }}" class="btn-premium" style="background: #e5e7eb; color: var(--text-muted); text-decoration: none;">Kembali</a>
            <button type="submit" class="btn-premium">Update Buku <i class="fas fa-save"></i></button>
        </div>
    </form>
</div>
@endsection