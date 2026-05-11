@extends('layouts.app')

@section('content')
<div class="premium-table-container" style="max-width: 600px;">
    <h3 style="margin: 0 0 1.5rem 0; color: var(--primary-dark);">Tambah Data Siswa</h3>

    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf
        
        <div style="margin-bottom: 1rem;">
            <label class="form-label" style="display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 600;">NIS</label>
            <input type="text" name="nis" class="form-control" required value="{{ old('nis') }}">
        </div>

        <div style="margin-bottom: 1rem;">
            <label class="form-label" style="display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 600;">Nama Lengkap</label>
            <input type="text" name="nama_siswa" class="form-control" required value="{{ old('nama_siswa') }}">
        </div>

        <div style="margin-bottom: 1rem;">
            <label class="form-label" style="display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 600;">Kelas</label>
            <input type="text" name="kelas" class="form-control" required value="{{ old('kelas') }}">
        </div>

        <div style="margin-bottom: 1rem;">
            <label class="form-label" style="display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 600;">Nomor HP</label>
            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}">
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <a href="{{ route('siswa.index') }}" class="btn-premium" style="background: #e5e7eb; color: var(--text-muted); text-decoration: none;">Kembali</a>
            <button type="submit" class="btn-premium">Simpan <i class="fas fa-save"></i></button>
        </div>
    </form>
</div>
@endsection