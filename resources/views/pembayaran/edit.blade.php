@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-4">Edit Pembayaran</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pembayaran.update', $pembayaran) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold">Kontrak</label>
            <select name="kontrak_sewa_id" class="w-full border p-2 rounded" required>
                @foreach($kontraks as $kontrak)
                    <option value="{{ $kontrak->id }}" {{ $pembayaran->kontrak_sewa_id == $kontrak->id ? 'selected' : '' }}>
                        {{ $kontrak->penyewa->nama_lengkap }} - Kamar {{ $kontrak->kamar->nomor_kamar }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold">Bulan</label>
                <input type="number" name="bulan" min="1" max="12" class="w-full border p-2 rounded" value="{{ old('bulan', $pembayaran->bulan) }}" required>
            </div>
            <div>
                <label class="block font-semibold">Tahun</label>
                <input type="number" name="tahun" min="2020" class="w-full border p-2 rounded" value="{{ old('tahun', $pembayaran->tahun) }}" required>
            </div>
        </div>

        <div>
            <label class="block font-semibold">Jumlah Bayar</label>
            <input type="number" name="jumlah_bayar" class="w-full border p-2 rounded" value="{{ old('jumlah_bayar', $pembayaran->jumlah_bayar) }}" required>
        </div>

        <div>
            <label class="block font-semibold">Tanggal Bayar</label>
            <input type="date" name="tanggal_bayar" class="w-full border p-2 rounded" value="{{ old('tanggal_bayar', $pembayaran->tanggal_bayar) }}" required>
        </div>

        <div>
            <label class="block font-semibold">Status</label>
            <select name="status" class="w-full border p-2 rounded" required>
                <option value="lunas" {{ $pembayaran->status == 'lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="tertunggak" {{ $pembayaran->status == 'tertunggak' ? 'selected' : '' }}>Tertunggak</option>
            </select>
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
        <a href="{{ route('pembayaran.index') }}" class="ml-2 text-gray-600">Batal</a>
    </form>
</div>
@endsection
