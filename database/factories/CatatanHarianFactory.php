<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CatatanHarian>
 */
class CatatanHarianFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul'=>$this->faker->sentence(),
            'isi'=>$this->faker->paragraph(),
            'kategori_id'=>$this->faker->numberBetween(1,4),
            'tanggal'=>$this->faker->dateTimeBetween(startDate: '-1 years', endDate: 'now')->format('Y-m-d'),
        ];
    }
}
