<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Terminal permissions
            'view terminals',
            'create terminals',
            'edit terminals',
            'delete terminals',
            
            // Armada permissions
            'view armadas',
            'create armadas',
            'edit armadas',
            'delete armadas',
            
            // Route permissions
            'view routes',
            'create routes',
            'edit routes',
            'delete routes',
            
            // Schedule permissions
            'view schedules',
            'create schedules',
            'edit schedules',
            'delete schedules',
            
            // Booking permissions
            'view all bookings',
            'view own bookings',
            'create bookings',
            'edit bookings',
            'delete bookings',
            'manage bookings',
            
            // Payment permissions
            'verify payments',
            'view payments',
            'upload payment proof',
            
            // Cancellation permissions
            'request cancellation',
            'manage cancellations',
            'approve cancellations',
            
            // Reschedule permissions
            'request reschedule',
            'manage reschedules',
            'approve reschedules',
            
            // Report permissions
            'view reports',
            'view detailed reports',
            'export reports',
            
            // User management
            'manage users',
            'view users',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        
        // User role
        $userRole = Role::create(['name' => 'user']);
        $userRole->givePermissionTo([
            'view schedules',
            'view own bookings',
            'create bookings',
            'upload payment proof',
            'request cancellation',
            'request reschedule',
        ]);

        // Admin role
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo([
            'view terminals',
            'create terminals',
            'edit terminals',
            'delete terminals',
            'view armadas',
            'create armadas',
            'edit armadas',
            'delete armadas',
            'view routes',
            'create routes',
            'edit routes',
            'delete routes',
            'view schedules',
            'create schedules',
            'edit schedules',
            'delete schedules',
            'view all bookings',
            'edit bookings',
            'delete bookings',
            'manage bookings',
            'verify payments',
            'view payments',
            'manage cancellations',
            'approve cancellations',
            'manage reschedules',
            'approve reschedules',
            'view reports',
            'manage users',
            'view users',
        ]);

        // Owner role
        $ownerRole = Role::create(['name' => 'owner']);
        $ownerRole->givePermissionTo([
            'view terminals',
            'view armadas',
            'view routes',
            'view schedules',
            'view all bookings',
            'view payments',
            'view reports',
            'view detailed reports',
            'export reports',
            'view users',
        ]);

        // Create default admin user if not exists
        $adminUser = User::where('email', 'admin@ticketing.com')->first();
        if (!$adminUser) {
            $adminUser = User::create([
                'name' => 'Administrator',
                'email' => 'admin@ticketing.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'no_telepon' => '081234567890',
            ]);
        }
        $adminUser->assignRole('admin');

        // Create default owner user if not exists
        $ownerUser = User::where('email', 'owner@ticketing.com')->first();
        if (!$ownerUser) {
            $ownerUser = User::create([
                'name' => 'Owner',
                'email' => 'owner@ticketing.com',
                'password' => bcrypt('password'),
                'role' => 'owner',
                'no_telepon' => '081234567891',
            ]);
        }
        $ownerUser->assignRole('owner');

        // Create default user if not exists
        $regularUser = User::where('email', 'user@ticketing.com')->first();
        if (!$regularUser) {
            $regularUser = User::create([
                'name' => 'Regular User',
                'email' => 'user@ticketing.com',
                'password' => bcrypt('password'),
                'role' => 'user',
                'no_telepon' => '081234567892',
            ]);
        }
        $regularUser->assignRole('user');
    }
}
