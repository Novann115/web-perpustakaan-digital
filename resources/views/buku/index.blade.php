@extends('layouts.app')

@section('content')
<div class="premium-table-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="margin: 0; color: var(--primary-dark);">Daftar Buku</h3>
        <a href="{{ route('buku.create') }}" class="btn-premium"><i class="fas fa-plus"></i> Tambah Buku</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Kategori & Rak</th>
                <th>Pengarang</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th style="width: 150px; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bukus as $b)
            <tr>
                <td><strong>{{ $b->judul }}</strong><br><small style="color:var(--text-muted);">{{ $b->penerbit }}</small></td>
                <td>
                    <span class="badge badge-success" style="margin-bottom: 4px; display: inline-block;">{{ $b->kategori->nama_kategori }}</span><br>
                    @if($b->kategori->rak)
                        <span style="font-size: 0.75rem; color: #4338ca; background: #e0e7ff; padding: 2px 6px; border-radius: 4px;"><i class="fas fa-layer-group"></i> Rak {{ $b->kategori->rak }}</span>
                    @else
                        <span style="font-size: 0.75rem; color: var(--text-muted);">Rak belum diset</span>
                    @endif
                </td>
                <td>{{ $b->penulis }}</td>
                <td>{{ $b->tahun_terbit }}</td>
                <td><strong>{{ $b->stok }}</strong></td>
                <td style="text-align: center; display: flex; justify-content: center; gap: 0.5rem;">
                    <a href="{{ route('buku.edit', $b->id) }}" class="btn-premium" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('buku.destroy', $b->id) }}" method="POST" onsubmit="event.preventDefault(); confirmDelete(this);">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-premium btn-danger" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
            @if($bukus->isEmpty())
            <tr><td colspan="6" style="text-align: center; color: var(--text-muted);">Belum ada data buku.</td></tr>
            @endif
        </tbody>
    </table>
</div>
@endsection