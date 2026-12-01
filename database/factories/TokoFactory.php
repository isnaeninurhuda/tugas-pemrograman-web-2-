<?php

namespace Database\Factories;

use App\Models\Toko;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Toko>
 */
class TokoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama'    => fake()->randomElement(['Sneaker Hub', 'Kicks Corner', 'Sole Station', 'Step Up Store', 'Urban Footwear']) . ' ' . fake()->city(),
            'kota'    => fake()->city(),
            'alamat'  => fake()->address(),
            'telepon' => fake()->numerify('08##########'),
            'email'   => fake()->unique()->safeEmail(),
        ];
    }
}
