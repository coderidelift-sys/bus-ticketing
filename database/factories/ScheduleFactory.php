<?php

namespace Database\Factories;

use App\Models\Armada;
use App\Models\Route;
use App\Models\Schedule;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScheduleFactory extends Factory
{
    protected $model = Schedule::class;

    public function definition()
    {
        return [
            'armada_id' => Armada::factory(),
            'route_id' => Route::factory(),
            'tanggal_keberangkatan' => $this->faker->dateTimeBetween('+1 days', '+1 month'),
            'waktu_keberangkatan' => $this->faker->time('H:i'),
            'waktu_kedatangan' => $this->faker->time('H:i', '+2 hours'), // Assuming a 2-hour trip duration
            'harga_tiket' => $this->faker->numberBetween(100000, 500000),
            'status' => $this->faker->randomElement(['tersedia', 'penuh', 'dibatalkan', 'selesai']),
            'terminal_keberangkatan_id' => $this->faker->numberBetween(1, 10), // Assuming terminal IDs are between 1 and 10
            'terminal_kedatangan_id' => $this->faker->numberBetween(1, 10), // Assuming terminal IDs are between 1 and 10
            'kuota_kursi' => $this->faker->numberBetween(20, 60), // Assuming bus capacity
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
