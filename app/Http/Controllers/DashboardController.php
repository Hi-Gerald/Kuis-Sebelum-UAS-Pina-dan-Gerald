<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Pembayaran;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKamar = Kamar::count();
        $kamarTerisi = Kamar::where('status', 'terisi')->count();
        $kamarTersedia = Kamar::where('status', 'tersedia')->count();

        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $pendapatanBulanIni = Pembayaran::whereMonth('tanggal_bayar', $bulanIni)
            ->whereYear('tanggal_bayar', $tahunIni)
            ->where('status', 'lunas')
            ->sum('jumlah_bayar');

        $jumlahTunggakan = Pembayaran::where('status', 'tertunggak')->count();

        return view('dashboard.index', compact(
            'totalKamar',
            'kamarTerisi',
            'kamarTersedia',
            'pendapatanBulanIni',
            'jumlahTunggakan'
        ));
    }
}
