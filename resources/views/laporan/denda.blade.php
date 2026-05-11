@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-red-500 to-red-600 p-6 rounded-xl shadow-md text-white">
        <p class="text-sm uppercase font-bold opacity-80">Total Pendapatan Denda</p>
        <h2 class="text-4xl font-extrabold mt-1">Rp {{ number_format($totalPemasukanDenda) }}</h2>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
            <span class="mr-2 text-red-500">💰</span> Rincian Denda Siswa
        </h3>

        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-sm font-bold text-gray-500 uppercase">Nama Siswa</th>
                    <th class="px-6 py-3 text-sm font-bold text-gray-500 uppercase">Buku</th>
                    <th class="px-6 py-3 text-sm font-bold text-gray-500 uppercase text-center">Terlambat</th>
                    <th class="px-6 py-3 text-sm font-bold text-gray-500 uppercase text-right">Jumlah Denda</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($laporanDenda as $item)
                <tr>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $item->siswa->nama_siswa }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $item->buku->judul_buku }}</td>
                    <td class="px-6 py-4 text-center">
                        @php
                            $deadline = \Carbon\Carbon::parse($item->tanggal_kembali);
                            $kembali = \Carbon\Carbon::parse($item->tanggal_dikembalikan);
                            $selisih = $kembali->diffInDays($deadline);
                        @endphp
                        <span class="text-red-500 font-bold">{{ $selisih }} Hari</span>
                    </td>
                    <td class="px-6 py-4 text-right font-bold text-gray-800">
                        Rp {{ number_format($item->denda) }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">Belum ada catatan denda masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection