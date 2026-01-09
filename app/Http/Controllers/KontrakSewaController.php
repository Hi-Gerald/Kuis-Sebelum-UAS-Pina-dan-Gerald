<?php

namespace App\Http\Controllers;

use App\Models\KontrakSewa;
use App\Models\Penyewa;
use App\Models\Kamar;
use Illuminate\Http\Request;

class KontrakSewaController extends Controller
{
    public function index()
    {
        $kontraks = KontrakSewa::with(['penyewa', 'kamar'])->latest()->paginate(10);
        return view('kontrak.index', compact('kontraks'));
    }

    public function create()
    {
        $penyewas = Penyewa::all();
        $kamars = Kamar::where('status', 'tersedia')->get();
        return view('kontrak.create', compact('penyewas', 'kamars'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penyewa_id' => 'required|exists:penyewa,id',
            'kamar_id' => 'required|exists:kamar,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ]);

        $kamar = Kamar::findOrFail($request->kamar_id);

        $kontrak = KontrakSewa::create([
            'penyewa_id' => $request->penyewa_id,
            'kamar_id' => $kamar->id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'harga_bulanan' => $kamar->harga_bulanan,
            'status' => 'aktif',
        ]);

        $kamar->update(['status' => 'terisi']);

        return redirect()->route('kontrak.index')->with('success', 'Kontrak berhasil dibuat.');
    }

    public function show(KontrakSewa $kontrak)
    {
        $kontrak->load(['penyewa', 'kamar', 'pembayaran']);
        return view('kontrak.show', compact('kontrak'));
    }

    public function updateStatus(KontrakSewa $kontrak)
    {
        $kontrak->status = $kontrak->status === 'aktif' ? 'selesai' : 'aktif';
        $kontrak->save();

        if ($kontrak->status === 'selesai') {
            $kontrak->kamar->update(['status' => 'tersedia']);
        }

        return back()->with('success', 'Status kontrak diperbarui.');
    }
}
