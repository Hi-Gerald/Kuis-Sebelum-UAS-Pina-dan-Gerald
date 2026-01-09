@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-4">Daftar Kontrak Sewa</h1>

    <div class="mb-4">
        <a href="{{ route('kontrak.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">+ Buat Kontrak</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full table-auto border">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2 border">Penyewa</th>
                <th class="p-2 border">Kamar</th>
                <th class="p-2 border">Durasi</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kontraks as $kontrak)
            <tr>
                <td class="p-2 border">{{ $kontrak->penyewa->nama_lengkap }}</td>
                <td class="p-2 border">{{ $kontrak->kamar->nomor_kamar }}</td>
                <td class="p-2 border">{{ $kontrak->tanggal_mulai->format('d M Y') }} - {{ $kontrak->tanggal_selesai->format('d M Y') }}</td>
                <td class="p-2 border">
                    <form action="{{ route('kontrak.status', $kontrak) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="text-sm px-2 py-1 rounded {{ $kontrak->status == 'aktif' ? 'bg-green-500 text-white' : 'bg-gray-400 text-white' }}">
                            {{ ucfirst($kontrak->status) }}
                        </button>
                    </form>
                </td>
                <td class="p-2 border">
                    <a href="{{ route('kontrak.show', $kontrak) }}" class="text-blue-600">Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $kontraks->links() }}
    </div>
</div>
@endsection
