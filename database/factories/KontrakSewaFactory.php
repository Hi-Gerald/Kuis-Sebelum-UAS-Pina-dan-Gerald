<?php

namespace Database\Factories;

use App\Models\KontrakSewa;
use Illuminate\Database\Eloquent\Factories\Factory;

class KontrakSewaFactory extends Factory
{
    protected $model = KontrakSewa::class;

    public function definition(): array
    {
        $mulai = $this->faker->dateTimeBetween('-6 months', 'now');
        $selesai = (clone $mulai)->modify('+6 months');

        return [
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'harga_bulanan' => $this->faker->randomElement([750000, 1000000, 1500000]),
            'status' => $this->faker->randomElement(['aktif', 'selesai']),
        ];
    }
}
