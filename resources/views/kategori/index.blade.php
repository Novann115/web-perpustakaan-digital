@extends('layouts.app')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div>
        <h3 style="margin: 0; color: var(--primary-dark);">Kategori & Koleksi Buku</h3>
        <p style="margin: 0; color: var(--text-muted); font-size: 0.9rem;">Kelola buku berdasarkan kategori dan lokasi rak</p>
    </div>
    <a href="{{ route('kategori.create') }}" class="btn-premium"><i class="fas fa-plus"></i> Tambah Kategori Baru</a>
</div>

@foreach($kategoris as $kategori)
<div class="premium-table-container" style="margin-bottom: 2.5rem; border-top: 4px solid var(--primary-color);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <h4 style="margin: 0; color: var(--primary-dark); font-size: 1.25rem;">{{ $kategori->nama_kategori }}</h4>
            @if($kategori->rak)
                <span class="badge" style="background:#e0e7ff; color:#3730a3; padding:6px 12px; font-weight:600; font-size: 0.85rem;"><i class="fas fa-layer-group"></i> Rak {{ $kategori->rak }}</span>
            @else
                <span style="color:var(--text-muted); font-size:0.85rem; padding:6px 0;">Rak belum diset</span>
            @endif
        </div>
        <div style="display: flex; gap: 0.5rem; align-items: center;">
            <a href="{{ route('kategori.edit', $kategori->id) }}" class="btn-premium" style="background: #f1f5f9; color: #475569; padding: 0.5rem 1rem; font-size: 0.85rem; box-shadow: none;"><i class="fas fa-edit"></i> Edit Kategori</a>
            <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST" onsubmit="event.preventDefault(); confirmDelete(this);" style="display:inline-block;">
                @csrf @method('DELETE')
                <button type="submit" class="btn-premium btn-danger" style="padding: 0.5rem 1rem; font-size: 0.85rem; box-shadow: none; background: #fee2e2; color: #b91c1c;"><i class="fas fa-trash"></i> Hapus</button>
            </form>
            <a href="{{ route('buku.create', ['kategori_id' => $kategori->id]) }}" class="btn-premium" style="padding: 0.5rem 1rem; font-size: 0.85rem; margin-left: 0.5rem;"><i class="fas fa-plus"></i> Tambah Buku</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th style="width: 80px; text-align: center;">Tahun</th>
                <th style="width: 120px; text-align: center;">Stok</th>
                <th style="width: 100px; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategori->bukus as $index => $buku)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        @if($buku->cover)
                            <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover" style="width: 40px; height: 55px; object-fit: cover; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        @else
                            <div style="width: 40px; height: 55px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #94a3b8;">
                                <i class="fas fa-book"></i>
                            </div>
                        @endif
                        <strong style="color: #334155;">{{ $buku->judul }}</strong>
                    </div>
                </td>
                <td style="color: #475569;">{{ $buku->penulis }}</td>
                <td style="color: #475569;">{{ $buku->penerbit }}</td>
                <td style="text-align: center; color: #64748b;">{{ $buku->tahun_terbit }}</td>
                <td style="text-align: center;">
                    @if($buku->stok > 0)
                        <span class="badge" style="background:#dcfce7; color:#166534;"><i class="fas fa-check-circle"></i> {{ $buku->stok }} Tersedia</span>
                    @else
                        <span class="badge" style="background:#fee2e2; color:#991b1b;"><i class="fas fa-times-circle"></i> Habis</span>
                    @endif
                </td>
                <td style="text-align: center; display: flex; justify-content: center; gap: 0.5rem;">
                    <a href="{{ route('buku.edit', $buku->id) }}" class="btn-premium" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" onsubmit="event.preventDefault(); confirmDelete(this);">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-premium btn-danger" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 3rem 1rem;">
                    <div style="color: #94a3b8; margin-bottom: 0.5rem;"><i class="fas fa-book-open fa-3x"></i></div>
                    <p style="margin: 0; color: #64748b;">Belum ada buku untuk kategori ini.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endforeach

@if($kategoris->isEmpty())
<div class="premium-table-container" style="text-align: center; padding: 4rem 2rem;">
    <div style="color: #cbd5e1; margin-bottom: 1rem;"><i class="fas fa-folder-open fa-4x"></i></div>
    <h4 style="color: #475569; margin-bottom: 0.5rem;">Belum ada kategori</h4>
    <p style="color: #64748b; margin-bottom: 1.5rem;">Silakan tambahkan kategori buku pertama Anda untuk mulai mengelola.</p>
    <a href="{{ route('kategori.create') }}" class="btn-premium"><i class="fas fa-plus"></i> Tambah Kategori</a>
</div>
@endif

@endsection