@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-4">Buat Kontrak Sewa</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kontrak.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block font-semibold">Pilih Penyewa</label>
            <select name="penyewa_id" class="w-full border p-2 rounded" required>
                <option value="">-- Pilih Penyewa --</option>
                @foreach($penyewas as $penyewa)
                    <option value="{{ $penyewa->id }}">{{ $penyewa->nama_lengkap }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-semibold">Pilih Kamar</label>
            <select name="kamar_id" class="w-full border p-2 rounded" required>
                <option value="">-- Pilih Kamar Tersedia --</option>
                @foreach($kamars as $kamar)
                    <option value="{{ $kamar->id }}">{{ $kamar->nomor_kamar }} - Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-semibold">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label class="block font-semibold">Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="w-full border p-2 rounded" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Kontrak</button>
        <a href="{{ route('kontrak.index') }}" class="ml-2 text-gray-600">Batal</a>
    </form>
</div>
@endsection
