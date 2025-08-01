<?php

namespace Database\Factories;

use App\Models\Route;
use App\Models\Terminal;
use Illuminate\Database\Eloquent\Factories\Factory;

class RouteFactory extends Factory
{
    protected $model = Route::class;

    public function definition()
    {
        return [
            'kota_asal' => Terminal::factory(),
            'kota_tujuan' => Terminal::factory(),
            // 'kode' => $this->faker->unique()->bothify('ROU-####'),
            // 'jarak' => $this->faker->numberBetween(50, 500),
            'estimasi_waktu_tempuh' => $this->faker->randomFloat(2, 1, 24), // Estimasi waktu tempuh dalam jam
            'harga_dasar' => $this->faker->numberBetween(100000, 500000), // Harga dasar dalam IDR
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
