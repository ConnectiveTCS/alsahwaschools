<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 
        Permission::factory()->create([
            'id' => 1,
            'name' => 'manage_users',
            'description' => 'Permission to manage user accounts',
        ]);
        Permission::factory()->create([
            'id' => 2,
            'name' => 'view_reports',
            'description' => 'Permission to view reports',
        ]);
        Permission::factory()->create([
            'id' => 3,
            'name' => 'edit_content',
            'description' => 'Permission to edit content',
        ]);
        Permission::factory()->create([
            'id' => 4,
            'name' => 'access_library',
            'description' => 'Permission to access library resources',
        ]);
        Permission::factory()->create([
            'id' => 5,
            'name' => 'manage_classes',
            'description' => 'Permission to manage classes and schedules',
        ]);
        Permission::factory()->create([
            'id' => 6,
            'name' => 'view_grades',
            'description' => 'Permission to view student grades',
        ]);
        Permission::factory()->create([
            'id' => 7,
            'name' => 'communicate_parents',
            'description' => 'Permission to communicate with parents',
        ]);
        Permission::factory()->create([
            'id' => 8,
            'name' => 'oversee_operations',
            'description' => 'Permission to oversee school operations',
        ]);
        Permission::factory()->create([
            'id' => 9,
            'name' => 'ensure_security',
            'description' => 'Permission to ensure school security',
        ]);
        Permission::factory()->create([
            'id' => 10,
            'name' => 'support_students',
            'description' => 'Permission to support student well-being',
        ]);
        Permission::factory()->create([
            'id' => 11,
            'name' => 'manage_announcements',
            'description' => 'Permission to manage school announcements',
        ]);
        Permission::factory()->create([
            'id' => 12,
            'name' => 'schedule_events',
            'description' => 'Permission to schedule school events',
        ]);
        Permission::factory()->create([
            'id' => 13,
            'name' => 'handle_emergencies',
            'description' => 'Permission to handle school emergencies',
        ]);
        Permission::factory()->create([
            'id' => 14,
            'name' => 'manage_inventory',
            'description' => 'Permission to manage school inventory',
        ]);
    }
}
