<?php

namespace App\Http\Controllers;

use App\Models\Penyewa;
use Illuminate\Http\Request;

class PenyewaController extends Controller
{
    public function index()
    {
        $penyewas = Penyewa::with('kontrakSewa.kamar')->latest()->paginate(10);
        return view('penyewa.index', compact('penyewas'));
    }

    public function create()
    {
        return view('penyewa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'nomor_telepon' => 'required|string|max:15',
            'nomor_ktp' => 'required|string|max:20|unique:penyewa',
            'alamat_asal' => 'required|string',
            'pekerjaan' => 'required|string|max:50',
        ]);

        Penyewa::create($request->all());

        return redirect()->route('penyewa.index')->with('success', 'Penyewa berhasil ditambahkan.');
    }

    public function show(Penyewa $penyewa)
    {
        $penyewa->load('kontrakSewa.kamar');
        return view('penyewa.show', compact('penyewa'));
    }

    public function edit(Penyewa $penyewa)
    {
        return view('penyewa.edit', compact('penyewa'));
    }

    public function update(Request $request, Penyewa $penyewa)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'nomor_telepon' => 'required|string|max:15',
            'nomor_ktp' => 'required|string|max:20|unique:penyewa,nomor_ktp,' . $penyewa->id,
            'alamat_asal' => 'required|string',
            'pekerjaan' => 'required|string|max:50',
        ]);

        $penyewa->update($request->all());

        return redirect()->route('penyewa.index')->with('success', 'Data penyewa berhasil diperbarui.');
    }

    public function destroy(Penyewa $penyewa)
    {
        if ($penyewa->kontrakSewa()->where('status', 'aktif')->exists()) {
            return back()->with('error', 'Tidak bisa menghapus penyewa dengan kontrak aktif.');
        }

        $penyewa->delete();

        return redirect()->route('penyewa.index')->with('success', 'Penyewa berhasil dihapus.');
    }
}
