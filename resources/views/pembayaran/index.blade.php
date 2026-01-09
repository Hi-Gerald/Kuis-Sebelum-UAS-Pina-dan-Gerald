@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-4">Riwayat Pembayaran</h1>

    <div class="mb-4">
        <a href="{{ route('pembayaran.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">+ Catat Pembayaran</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full table-auto border">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2 border">Penyewa</th>
                <th class="p-2 border">Kamar</th>
                <th class="p-2 border">Bulan</th>
                <th class="p-2 border">Jumlah</th>
                <th class="p-2 border">Tanggal Bayar</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembayarans as $pembayaran)
            <tr>
                <td class="p-2 border">{{ $pembayaran->kontrakSewa->penyewa->nama_lengkap }}</td>
                <td class="p-2 border">{{ $pembayaran->kontrakSewa->kamar->nomor_kamar }}</td>
                <td class="p-2 border">{{ $pembayaran->bulan }}/{{ $pembayaran->tahun }}</td>
                <td class="p-2 border">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                <td class="p-2 border">{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d M Y') }}</td>
                <td class="p-2 border">
                    <span class="px-2 py-1 rounded-full text-white {{ $pembayaran->status == 'lunas' ? 'bg-green-500' : 'bg-red-500' }}">
                        {{ ucfirst($pembayaran->status) }}
                    </span>
                </td>
                <td class="p-2 border flex gap-2">
                    <a href="{{ route('pembayaran.edit', $pembayaran) }}" class="text-blue-600">Edit</a>
                    <form action="{{ route('pembayaran.destroy', $pembayaran) }}" method="POST" onsubmit="return confirm('Yakin hapus pembayaran ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $pembayarans->links() }}
    </div>
</div>
@endsection
