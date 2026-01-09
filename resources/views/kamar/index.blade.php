@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-4">Daftar Kamar</h1>

    <div class="mb-4">
        <a href="{{ route('kamar.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">+ Tambah Kamar</a>
    </div>

    <form method="GET" class="mb-4 flex gap-4">
        <select name="status" class="border p-2 rounded">
            <option value="">-- Semua Status --</option>
            <option value="tersedia">Tersedia</option>
            <option value="terisi">Terisi</option>
        </select>
        <select name="tipe" class="border p-2 rounded">
            <option value="">-- Semua Tipe --</option>
            <option value="standard">Standard</option>
            <option value="deluxe">Deluxe</option>
            <option value="vip">VIP</option>
        </select>
        <button class="bg-gray-700 text-white px-4 py-2 rounded">Filter</button>
    </form>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full table-auto border">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2 border">No</th>
                <th class="p-2 border">Nomor</th>
                <th class="p-2 border">Tipe</th>
                <th class="p-2 border">Harga</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kamars as $kamar)
            <tr>
                <td class="p-2 border">{{ $loop->iteration }}</td>
                <td class="p-2 border">{{ $kamar->nomor_kamar }}</td>
                <td class="p-2 border">{{ ucfirst($kamar->tipe) }}</td>
                <td class="p-2 border">Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }}</td>
                <td class="p-2 border">
                    <span class="px-2 py-1 rounded-full text-white {{ $kamar->status == 'tersedia' ? 'bg-green-500' : 'bg-red-500' }}">
                        {{ ucfirst($kamar->status) }}
                    </span>
                </td>
                <td class="p-2 border flex gap-2">
                    <a href="{{ route('kamar.edit', $kamar) }}" class="text-blue-600">Edit</a>
                    <form action="{{ route('kamar.destroy', $kamar) }}" method="POST" onsubmit="return confirm('Yakin hapus kamar ini?')">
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
        {{ $kamars->links() }}
    </div>
</div>
@endsection
