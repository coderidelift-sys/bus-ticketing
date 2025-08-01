<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class,
            TerminalSeeder::class,
            ArmadaSeeder::class,
            RouteSeeder::class,
            ScheduleSeeder::class,
RoleSeeder::class,
        ]);
    }
}
