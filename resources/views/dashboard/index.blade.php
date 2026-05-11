@extends('layouts.app')

@section('content')
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem;">
        <!-- Stat Card 1 -->
        <div class="stat-card">
            <div class="info">
                <p>Total Buku</p>
                <h3>{{ $totalBuku }}</h3>
            </div>
            <div class="icon">
                <i class="fas fa-book"></i>
            </div>
        </div>

        <!-- Stat Card 2 -->
        <div class="stat-card">
            <div class="info">
                <p>Total Siswa</p>
                <h3>{{ $totalSiswa }}</h3>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>

        <!-- Stat Card 3 -->
        <div class="stat-card">
            <div class="info">
                <p>Sedang Dipinjam</p>
                <h3>{{ $totalPeminjaman }}</h3>
            </div>
            <div class="icon">
                <i class="fas fa-hand-holding-heart"></i>
            </div>
        </div>

        <!-- Stat Card 4 -->
        <div class="stat-card">
            <div class="info">
                <p>Admin / User Aktif</p>
                <h3>{{ $totalUser }}</h3>
            </div>
            <div class="icon">
                <i class="fas fa-user-shield"></i>
            </div>
        </div>

        <!-- Stat Card 5 -->
        <div class="stat-card">
            <div class="info">
                <p>Total Denda</p>
                <h3>Rp {{ number_format($totalDenda, 0, ',', '.') }}</h3>
            </div>
            <div class="icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
    </div>

    <div class="premium-table-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="margin: 0; color: var(--primary-dark);">Peminjaman Terkini</h3>
            <a href="{{ route('peminjaman.index') }}" class="btn-premium" style="font-size: 0.9rem;">Lihat Semua</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentPeminjamans as $p)
                    <tr>
                        <td><strong>{{ $p->siswa->nama_siswa }}</strong><br><small
                                style="color:var(--text-muted);">{{ $p->siswa->kelas }}</small></td>
                        <td>{{ $p->buku->judul }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                        <td>
                            @if($p->status == 'dipinjam')
                                <span class="badge badge-warning">Dipinjam</span>
                            @else
                                <span class="badge badge-success">Dikembalikan</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--text-muted);">Belum ada data peminjaman terkini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="premium-table-container" style="margin-top: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="margin: 0; color: var(--primary-dark);">Laporan Denda Terkini</h3>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Buku</th>
                    <th>Tgl Kembali</th>
                    <th>Denda</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporanDenda as $d)
                    <tr>
                        <td><strong>{{ $d->siswa->nama_siswa }}</strong><br><small
                                style="color:var(--text-muted);">{{ $d->siswa->kelas }}</small></td>
                        <td>{{ $d->buku->judul }}</td>
                        <td>{{ \Carbon\Carbon::parse($d->tanggal_kembali)->format('d M Y') }}</td>
                        <td style="color: #e74c3c; font-weight: bold;">Rp {{ number_format($d->denda, 0, ',', '.') }}</td>
                        <td>
                            @if($d->status_denda == 'lunas')
                                <span class="badge badge-success">Lunas</span>
                            @else
                                <span class="badge badge-danger">Belum Lunas</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada laporan denda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection