@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-4">Edit Kamar</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kamar.update', $kamar) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold">Nomor Kamar</label>
            <input type="text" name="nomor_kamar" class="w-full border p-2 rounded" value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}" required>
        </div>

        <div>
            <label class="block font-semibold">Tipe</label>
            <select name="tipe" class="w-full border p-2 rounded" required>
                <option value="standard" {{ $kamar->tipe == 'standard' ? 'selected' : '' }}>Standard</option>
                <option value="deluxe" {{ $kamar->tipe == 'deluxe' ? 'selected' : '' }}>Deluxe</option>
                <option value="vip" {{ $kamar->tipe == 'vip' ? 'selected' : '' }}>VIP</option>
            </select>
        </div>

        <div>
            <label class="block font-semibold">Harga Bulanan</label>
            <input type="number" name="harga_bulanan" class="w-full border p-2 rounded" value="{{ old('harga_bulanan', $kamar->harga_bulanan) }}" required>
        </div>

        <div>
            <label class="block font-semibold">Fasilitas</label>
            <textarea name="fasilitas" class="w-full border p-2 rounded" required>{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
        </div>

        <div>
            <label class="block font-semibold">Status</label>
            <select name="status" class="w-full border p-2 rounded" required>
                <option value="tersedia" {{ $kamar->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="terisi" {{ $kamar->status == 'terisi' ? 'selected' : '' }}>Terisi</option>
            </select>
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
        <a href="{{ route('kamar.index') }}" class="ml-2 text-gray-600">Batal</a>
    </form>
</div>
@endsection
