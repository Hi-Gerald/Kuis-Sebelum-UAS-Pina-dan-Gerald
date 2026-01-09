<?php

namespace Database\Factories;

use App\Models\Penyewa;
use Illuminate\Database\Eloquent\Factories\Factory;

class PenyewaFactory extends Factory
{
    protected $model = Penyewa::class;

    public function definition(): array
    {
        return [
            'nama_lengkap' => $this->faker->name(),
            'nomor_telepon' => $this->faker->phoneNumber(),
            'nomor_ktp' => $this->faker->unique()->numerify('##########'),
            'alamat_asal' => $this->faker->address(),
            'pekerjaan' => $this->faker->randomElement(['Mahasiswa', 'Karyawan', 'Freelancer']),
        ];
    }
}
