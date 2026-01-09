<?php

namespace Database\Factories;

use App\Models\Kamar;
use Illuminate\Database\Eloquent\Factories\Factory;

class KamarFactory extends Factory
{
    protected $model = Kamar::class;

    public function definition(): array
    {
        static $counter = 1;

        return [
            'nomor_kamar' => 'K' . $counter++,
            'tipe' => $this->faker->randomElement(['standard', 'deluxe', 'vip']),
            'harga_bulanan' => $this->faker->randomElement([750000, 1000000, 1500000]),
            'fasilitas' => implode(', ', $this->faker->randomElements(['AC', 'WiFi', 'Lemari', 'Kamar Mandi Dalam', 'Meja Belajar'], 3)),
            'status' => 'tersedia',
        ];
    }
}
