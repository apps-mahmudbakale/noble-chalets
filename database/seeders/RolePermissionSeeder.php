<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Clear cached roles/permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Bookings / reservations
            'bookings.view',
            'bookings.create',
            'bookings.edit',
            'bookings.delete',
            // Rooms
            'rooms.view',
            'rooms.create',
            'rooms.edit',
            'rooms.delete',
            // Guests
            'guests.view',
            // Expenses
            'expenses.view',
            'expenses.create',
            'expenses.edit',
            'expenses.delete',
            // Reports
            'reports.view',
            // Staff
            'staff.view',
            'staff.create',
            'staff.edit',
            'staff.delete',
            // Users / roles (super-admin only)
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'roles.manage',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // admin — full access
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions($permissions);

        // staff — day-to-day operations, no user/role management
        $staff = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $staff->syncPermissions([
            'bookings.view', 'bookings.create', 'bookings.edit',
            'rooms.view',
            'guests.view',
            'expenses.view',
            'staff.view',
        ]);

        // frontdesk — check-ins, reservations, guests, and room visibility
        $frontdesk = Role::firstOrCreate(['name' => 'frontdesk', 'guard_name' => 'web']);
        $frontdesk->syncPermissions([
            'bookings.view', 'bookings.create', 'bookings.edit',
            'rooms.view',
            'guests.view',
        ]);

        // Assign admin role to existing admin user
        $adminUser = User::where('email', 'mahmud@noblechalets.ch')->first();
        if ($adminUser && ! $adminUser->hasRole('admin')) {
            $adminUser->assignRole('admin');
        }
    }
}
