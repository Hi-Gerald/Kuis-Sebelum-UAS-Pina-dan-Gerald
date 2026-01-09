<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kamar;
use App\Models\Penyewa;
use App\Models\KontrakSewa;
use App\Models\Pembayaran;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $kamars = Kamar::factory(20)->create();
        $penyewas = Penyewa::factory(10)->create();

        $kontraks = collect();
        for ($i = 0; $i < 8; $i++) {
            $penyewa = $penyewas->random();
            $kamar = $kamars->where('status', 'tersedia')->random();

            $kontrak = KontrakSewa::factory()->create([
                'penyewa_id' => $penyewa->id,
                'kamar_id' => $kamar->id,
                'harga_bulanan' => $kamar->harga_bulanan,
                'status' => 'aktif',
            ]);

            $kamar->update(['status' => 'terisi']);
            $kontraks->push($kontrak);
        }

        foreach ($kontraks as $kontrak) {
            Pembayaran::factory(2)->create([
                'kontrak_sewa_id' => $kontrak->id,
                'jumlah_bayar' => $kontrak->harga_bulanan,
            ]);
        }
    }
}
