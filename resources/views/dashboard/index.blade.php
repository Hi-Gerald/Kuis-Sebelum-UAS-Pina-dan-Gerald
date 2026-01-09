@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-lg font-semibold">Total Kamar</h2>
            <p class="text-3xl font-bold text-blue-600">{{ $totalKamar }}</p>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-lg font-semibold">Kamar Terisi</h2>
            <p class="text-3xl font-bold text-red-500">{{ $kamarTerisi }}</p>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-lg font-semibold">Kamar Tersedia</h2>
            <p class="text-3xl font-bold text-green-500">{{ $kamarTersedia }}</p>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-lg font-semibold">Pendapatan Bulan Ini</h2>
            <p class="text-3xl font-bold text-emerald-600">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-lg font-semibold">Pembayaran Tertunggak</h2>
            <p class="text-3xl font-bold text-yellow-600">{{ $jumlahTunggakan }}</p>
        </div>
    </div>
</div>
@endsection
