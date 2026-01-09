@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-4">Tambah Penyewa</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('penyewa.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block font-semibold">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="w-full border p-2 rounded" value="{{ old('nama_lengkap') }}" required>
        </div>

        <div>
            <label class="block font-semibold">Nomor Telepon</label>
            <input type="text" name="nomor_telepon" class="w-full border p-2 rounded" value="{{ old('nomor_telepon') }}" required>
        </div>

        <div>
            <label class="block font-semibold">Nomor KTP</label>
            <input type="text" name="nomor_ktp" class="w-full border p-2 rounded" value="{{ old('nomor_ktp') }}" required>
        </div>

        <div>
            <label class="block font-semibold">Alamat Asal</label>
            <textarea name="alamat_asal" class="w-full border p-2 rounded" required>{{ old('alamat_asal') }}</textarea>
        </div>

        <div>
            <label class="block font-semibold">Pekerjaan</label>
            <input type="text" name="pekerjaan" class="w-full border p-2 rounded" value="{{ old('pekerjaan') }}" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('penyewa.index') }}" class="ml-2 text-gray-600">Batal</a>
    </form>
</div>
@endsection
