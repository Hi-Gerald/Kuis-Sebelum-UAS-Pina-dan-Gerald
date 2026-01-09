<?php

namespace Database\Factories;

use App\Models\Pembayaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class PembayaranFactory extends Factory
{
    protected $model = Pembayaran::class;

    public function definition(): array
    {
        return [
            'bulan' => $this->faker->numberBetween(1, 12),
            'tahun' => $this->faker->year(),
            'jumlah_bayar' => $this->faker->randomElement([750000, 1000000, 1500000]),
            'tanggal_bayar' => $this->faker->date(),
            'status' => $this->faker->randomElement(['lunas', 'tertunggak']),
            'keterangan' => $this->faker->optional()->sentence(),
        ];
    }
}
