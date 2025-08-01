<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run()
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@bus.com',
            'password' => bcrypt('password')
        ]);
        $admin->assignRole('admin');

        $owner = User::create([
            'name' => 'Bus Owner',
            'email' => 'owner@bus.com',
            'password' => bcrypt('password')
        ]);
        $owner->assignRole('owner');

        User::factory()
            ->count(10)
            ->create()
            ->each(fn ($user) => $user->assignRole('user'));
    }
}
