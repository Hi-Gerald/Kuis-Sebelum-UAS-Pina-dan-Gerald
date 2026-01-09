@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-4">Daftar Penyewa</h1>

    <div class="mb-4">
        <a href="{{ route('penyewa.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">+ Tambah Penyewa</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full table-auto border">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2 border">No</th>
                <th class="p-2 border">Nama</th>
                <th class="p-2 border">No. Telepon</th>
                <th class="p-2 border">KTP</th>
                <th class="p-2 border">Kamar Disewa</th>
                <th class="p-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penyewas as $penyewa)
            <tr>
                <td class="p-2 border">{{ $loop->iteration }}</td>
                <td class="p-2 border">{{ $penyewa->nama_lengkap }}</td>
                <td class="p-2 border">{{ $penyewa->nomor_telepon }}</td>
                <td class="p-2 border">{{ $penyewa->nomor_ktp }}</td>
                <td class="p-2 border">
                    @php
                        $kontrakAktif = $penyewa->kontrakSewa->firstWhere('status', 'aktif');
                    @endphp
                    {{ $kontrakAktif ? $kontrakAktif->kamar->nomor_kamar : '-' }}
                </td>
                <td class="p-2 border flex gap-2">
                    <a href="{{ route('penyewa.show', $penyewa) }}" class="text-green-600">Detail</a>
                    <a href="{{ route('penyewa.edit', $penyewa) }}" class="text-blue-600">Edit</a>
                    <form action="{{ route('penyewa.destroy', $penyewa) }}" method="POST" onsubmit="return confirm('Yakin hapus penyewa ini?')">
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
        {{ $penyewas->links() }}
    </div>
</div>
@endsection
