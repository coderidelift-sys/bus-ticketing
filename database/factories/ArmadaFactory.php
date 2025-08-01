<?php

namespace Database\Factories;

use App\Models\Armada;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArmadaFactory extends Factory
{
    protected $model = Armada::class;

    public function definition()
    {
        return [
            'plat_nomor' => 'ARM-'.$this->faker->unique()->numberBetween(100,999),
            'nama_armada' => $this->faker->company.' Bus',
            'jenis_bus' => $this->faker->randomElement(['Executive', 'Ekonomi', 'VIP']),
            'kapasitas_kursi' => $this->faker->numberBetween(20,60),
            'status' => $this->faker->randomElement(['aktif', 'maintenance']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
