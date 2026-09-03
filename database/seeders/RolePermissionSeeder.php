<?php

namespace Database\Seeders;

use App\Models\RolePermission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissionKeys = [
            'dashboard.view',
            'properties.view',
            'properties.manage',
            'bookings.view',
            'bookings.manage',
            'calendar.view',
            'facebook.manage',
            'reports.view',
            'customers.manage',
            'inquiries.manage',
            'categories.manage',
            'locations.manage',
            'users.manage',
            'settings.manage',
        ];

        $agentAllowed = [
            'dashboard.view', 'properties.view', 'properties.manage',
            'bookings.view', 'bookings.manage', 'calendar.view',
            'facebook.manage', 'reports.view', 'customers.manage', 'inquiries.manage',
        ];

        foreach ($permissionKeys as $key) {
            RolePermission::query()->updateOrCreate(
                ['role' => 'admin', 'permission_key' => $key],
                ['allowed' => true]
            );

            RolePermission::query()->updateOrCreate(
                ['role' => 'agent', 'permission_key' => $key],
                ['allowed' => in_array($key, $agentAllowed, true)]
            );
        }
    }
}
