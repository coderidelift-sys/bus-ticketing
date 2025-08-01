<?php

namespace Database\Factories;

use App\Models\Terminal;
use Illuminate\Database\Eloquent\Factories\Factory;

class TerminalFactory extends Factory
{
    protected $model = Terminal::class;

    public function definition()
    {
        return [
            'nama_terminal' => $this->faker->city.' Terminal',
            'alamat' => $this->faker->address,
            'kota' => $this->faker->city,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
