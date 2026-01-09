@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-4">Detail Kontrak Sewa</h1>

    <div class="bg-white p-4 rounded shadow mb-6">
        <p><strong>Penyewa:</strong> {{ $kontrak->penyewa->nama_lengkap }}</p>
        <p><strong>Kamar:</strong> {{ $kontrak->kamar->nomor_kamar }}</p>
        <p><strong>Harga Bulanan:</strong> Rp {{ number_format($kontrak->harga_bulanan, 0, ',', '.') }}</p>
        <p><strong>Durasi:</strong> {{ $kontrak->tanggal_mulai->format('d M Y') }} - {{ $kontrak->tanggal_selesai->format('d M Y') }}</p>
        <p><strong>Status:</strong> {{ ucfirst($kontrak->status) }}</p>
    </div>

    <h2 class="text-xl font-semibold mb-2">Riwayat Pembayaran</h2>
    <table class="w-full table-auto border">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2 border">Bulan</th>
                <th class="p-2 border">Tahun</th>
                <th class="p-2 border">Jumlah</th>
                <th class="p-2 border">Tanggal Bayar</th>
                <th class="p-2 border">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kontrak->pembayaran as $bayar)
            <tr>
                <td class="p-2 border">{{ $bayar->bulan }}</td>
                <td class="p-2 border">{{ $bayar->tahun }}</td>
                <td class="p-2 border">Rp {{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}</td>
                <td class="p-2 border">{{ \Carbon\Carbon::parse($bayar->tanggal_bayar)->format('d M Y') }}</td>
                <td class="p-2 border">
                    <span class="px-2 py-1 rounded-full text-white {{ $bayar->status == 'lunas' ? 'bg-green-500' : 'bg-red-500' }}">
                        {{ ucfirst($bayar->status) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="p-2 border text-center text-gray-500">Belum ada pembayaran</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        <a href="{{ route('kontrak.index') }}" class="text-blue-600">← Kembali ke daftar</a>
    </div>
</div>
@endsection
