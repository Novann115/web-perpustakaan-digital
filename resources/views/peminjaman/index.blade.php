@extends('layouts.app')

@section('content')
<div class="premium-table-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="margin: 0; color: var(--primary-dark);">Data Peminjaman</h3>
        <a href="{{ route('peminjaman.create') }}" class="btn-premium"><i class="fas fa-hand-holding-heart"></i> Pinjam Buku</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Siswa Peminjam</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Denda</th>
                <th style="width: 150px; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjamans as $p)
            <tr>
                <td><strong>{{ $p->siswa->nama_siswa }}</strong><br><small style="color:var(--text-muted);">{{ $p->siswa->kelas }}</small></td>
                <td>{{ $p->buku->judul }}</td>
                <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                <td>{{ $p->tanggal_kembali ? \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') : '-' }}</td>
                <td>
                    @if($p->status == 'dipinjam')
                        <span class="badge badge-warning">Dipinjam</span>
                    @else
                        <span class="badge badge-success">Dikembalikan</span>
                    @endif
                </td>
                <td>
                    @php
                        $tampilDenda = $p->denda;
                        if ($p->status == 'dipinjam') {
                            $tgl_pinjam = \Carbon\Carbon::parse($p->tanggal_pinjam)->startOfDay();
                            $durasiPinjam = $tgl_pinjam->diffInDays(\Carbon\Carbon::now()->startOfDay(), false);
                            if ($durasiPinjam > 3) {
                                $hariTelat = $durasiPinjam - 3;
                                $tampilDenda = $hariTelat * 2000;
                            } else {
                                $tampilDenda = 0;
                            }
                        }
                    @endphp
                    <strong style="color: #b91c1c;">Rp {{ number_format($tampilDenda, 0, ',', '.') }}</strong>
                </td>
                <td style="text-align: center; display: flex; justify-content: center; gap: 0.5rem;">
                    @if($p->status == 'dipinjam')
                    <form action="{{ route('peminjaman.kembalikan', $p->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-premium" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: linear-gradient(135deg, #3b82f6, #1d4ed8);">Kembalikan</button>
                    </form>
                    @else
                    <div style="display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                        <span style="color: var(--text-muted); font-size: 0.8rem;"><i class="fas fa-check"></i> Selesai</span>
                        <form action="{{ route('peminjaman.destroy', $p->id) }}" method="POST" onsubmit="event.preventDefault(); confirmDelete(this);" style="display:inline-block;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-premium btn-danger" style="padding: 0.3rem 0.6rem; font-size: 0.75rem; background: #fee2e2; color: #b91c1c; box-shadow: none;" title="Hapus Histori"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                    @endif
                </td>
            </tr>
            @endforeach
            @if($peminjamans->isEmpty())
            <tr><td colspan="7" style="text-align: center; color: var(--text-muted);">Belum ada data peminjaman.</td></tr>
            @endif
        </tbody>
    </table>
</div>

@php
    $peminjamansDenganDenda = $peminjamans->where('status', 'dikembalikan')->where('denda', '>', 0);
@endphp

<div class="premium-table-container" style="margin-top: 2.5rem; border-top: 4px solid #f59e0b;">
    <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
        <i class="fas fa-file-invoice-dollar" style="color: #f59e0b; font-size: 1.5rem;"></i>
        <div>
            <h3 style="margin: 0; color: #b91c1c;">Pembayaran Denda</h3>
            <p style="margin: 0; color: var(--text-muted); font-size: 0.9rem;">Daftar tagihan denda siswa dari peminjaman yang terlambat dikembalikan.</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Siswa</th>
                <th>Buku</th>
                <th>Total Denda</th>
                <th>Status Pembayaran</th>
                <th style="width: 150px; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjamansDenganDenda as $p)
            <tr>
                <td><strong>{{ $p->siswa->nama_siswa }}</strong><br><small style="color:var(--text-muted);">{{ $p->siswa->kelas }}</small></td>
                <td>{{ $p->buku->judul }}</td>
                <td><strong style="color: #b91c1c;">Rp {{ number_format($p->denda, 0, ',', '.') }}</strong></td>
                <td>
                    @if($p->status_denda === 'lunas')
                        <span class="badge" style="background:#dcfce7; color:#166534;"><i class="fas fa-check-circle"></i> Lunas</span>
                    @else
                        <span class="badge" style="background:#fee2e2; color:#991b1b;"><i class="fas fa-times-circle"></i> Belum Lunas</span>
                    @endif
                </td>
                <td style="text-align: center;">
                    <div style="display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                        @if($p->status_denda === 'lunas')
                            <span style="color: var(--text-muted); font-size: 0.8rem;"><i class="fas fa-check"></i> Sudah Dibayar</span>
                        @else
                            <form action="{{ route('peminjaman.bayar_denda', $p->id) }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="btn-premium" style="padding: 0.3rem 0.6rem; font-size: 0.75rem; background: linear-gradient(135deg, #10b981, #059669); box-shadow: none;"><i class="fas fa-money-bill-wave"></i> Bayar Denda</button>
                            </form>
                        @endif
                        <form action="{{ route('peminjaman.destroy', $p->id) }}" method="POST" onsubmit="event.preventDefault(); confirmDelete(this);" style="margin: 0;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-premium btn-danger" style="padding: 0.3rem 0.6rem; font-size: 0.75rem; background: #fee2e2; color: #b91c1c; box-shadow: none;" title="Hapus Tagihan"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 2rem 1rem;">
                    <div style="color: #cbd5e1; margin-bottom: 0.5rem;"><i class="fas fa-smile-beam fa-3x"></i></div>
                    <p style="margin: 0; color: #64748b;">Belum ada tagihan denda saat ini.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:2rem; padding: 1rem; background: #fffbeb; border-left: 4px solid #f59e0b; border-radius: 8px;">
    <strong>Info Denda:</strong> Batas maksimal peminjaman adalah 3 hari. Denda Rp2.000 / hari jika melewati batas.
</div>
@endsection