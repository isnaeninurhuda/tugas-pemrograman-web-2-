<?php

namespace Database\Factories;

use App\Models\Karyawan;
use App\Models\Toko;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Karyawan>
 */
class KaryawanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'toko_id'       => Toko::factory(),
            'nama'          => fake()->name(),
            'nip'           => fake()->unique()->numerify('##########'),
            'email'         => fake()->unique()->safeEmail(),
            'telepon'       => fake()->numerify('08##########'),
            'jabatan'       => fake()->randomElement(['Kasir', 'Sales', 'Manajer', 'Gudang', 'Supervisor']),
            'gaji'          => fake()->numberBetween(30, 100) * 100000,
            'tanggal_masuk' => fake()->dateTimeBetween('-5 years', 'now')->format('Y-m-d'),
        ];
    }
}
