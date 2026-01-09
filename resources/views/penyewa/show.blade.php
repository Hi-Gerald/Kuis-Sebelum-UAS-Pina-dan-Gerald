@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-4">Detail Penyewa</h1>

    <div class="bg-white p-4 rounded shadow">
        <p><strong>Nama:</strong> {{ $penyewa->nama_lengkap }}</p>
        <p><strong>Telepon:</strong> {{ $penyewa->nomor_telepon }}</p>
        <p><strong>KTP:</strong> {{ $penyewa->nomor_ktp }}</p>
        <p><strong>Alamat:</strong> {{ $penyewa->alamat_asal }}</p>
        <p><strong>Pekerjaan:</strong> {{ $penyewa->pekerjaan }}</p>
    </div>

    <h2 class="text-xl font-semibold mt-6 mb-2">Riwayat Kontrak</h2>
    <table class="w-full table-auto border">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2 border">Kamar</th>
                <th class="p-2 border">Mulai</th>
                <th class="p-2 border">Selesai</th>
                <th class="p-2 border">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penyewa->kontrakSewa as $kontrak)
            <tr>
                <td class="p-2 border">{{ $kontrak->kamar->nomor_kamar }}</td>
                <td class="p-2 border">{{ $kontrak->tanggal_mulai->format('d M Y') }}</td>
                <td class="p-2 border">{{ $kontrak->tanggal_selesai->format('d M Y') }}</td>
                <td class="p-2 border">{{ ucfirst($kontrak->status) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="p-2 border text-center text-gray-500">Belum ada kontrak</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        <a href="{{ route('penyewa.index') }}" class="text-blue-600">← Kembali ke daftar</a>
    </div>
</div>
@endsection
