@extends('layouts.app')

@section('content')
<div class="premium-table-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="margin: 0; color: var(--primary-dark);">Data Siswa</h3>
        <a href="{{ route('siswa.create') }}" class="btn-premium"><i class="fas fa-plus"></i> Tambah Siswa</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>NIS</th>
                <th>Nama Lengkap</th>
                <th>Kelas</th>
                <th>Nomor HP</th>
                <th>Buku Dipinjam</th>
                <th style="width: 150px; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($siswas as $s)
            <tr>
                <td>{{ $s->nis }}</td>
                <td><strong>{{ $s->nama_siswa }}</strong></td>
                <td>{{ $s->kelas }}</td>
                <td>{{ $s->no_hp ?? '-' }}</td>
                <td>
                    @forelse($s->peminjamans as $pinjam)
                        <span class="badge badge-warning" style="font-size: 0.75rem; margin-bottom: 2px; display: inline-block;">{{ $pinjam->buku->judul }}</span><br>
                    @empty
                        <span style="color:var(--text-muted); font-size:0.8rem;">Tidak ada</span>
                    @endforelse
                </td>
                <td style="text-align: center; display: flex; justify-content: center; gap: 0.5rem;">
                    <a href="{{ route('siswa.edit', $s->id) }}" class="btn-premium" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" onsubmit="event.preventDefault(); confirmDelete(this);">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-premium btn-danger" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
            @if($siswas->isEmpty())
            <tr><td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada data siswa.</td></tr>
            @endif
        </tbody>
    </table>
</div>
@endsection