@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-4">Catat Pembayaran</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pembayaran.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block font-semibold">Kontrak</label>
            <select name="kontrak_sewa_id" class="w-full border p-2 rounded" required>
                <option value="">-- Pilih Kontrak --</option>
                @foreach($kontraks as $kontrak)
                    <option value="{{ $kontrak->id }}">
                        {{ $kontrak->penyewa->nama_lengkap }} - Kamar {{ $kontrak->kamar->nomor_kamar }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold">Bulan</label>
                <input type="number" name="bulan" min="1" max="12" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block font-semibold">Tahun</label>
                <input type="number" name="tahun" min="2020" class="w-full border p-2 rounded" required>
            </div>
        </div>

        <div>
            <label class="block font-semibold">Jumlah Bayar</label>
            <input type="number" name="jumlah_bayar" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label class="block font-semibold">Tanggal Bayar</label>
            <input type="date" name="tanggal_bayar" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label class="block font-semibold">Status</label>
            <select name="status" class="w-full border p-2 rounded" required>
                <option value="lunas">Lunas</option>
                <option value="tertunggak">Tertunggak</option>
            </select>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('pembayaran.index') }}" class="ml-2 text-gray-600">Batal</a>
    </form>
</div>
@endsection
