<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //admin role
        Role::factory()->create([
            'id' => 1,
            'name' => 'Admin',
            'description' => 'Administrator with full permissions',
        ]);
        //teacher role
        Role::factory()->create([
            'id' => 2,
            'name' => 'Teacher',
            'description' => 'Teacher with limited permissions',
        ]);
        //student role
        Role::factory()->create([
            'id' => 3,
            'name' => 'Student',
            'description' => 'Student with minimal permissions',
        ]);
        //parent role
        Role::factory()->create([
            'id' => 4,
            'name' => 'Parent',
            'description' => 'Parent with view permissions',
        ]);     
        // admin staff role
        Role::factory()->create([
            'id' => 5,
            'name' => 'Admin Staff',
            'description' => 'Administrative staff with specific permissions',
        ]);
        // principal role
        Role::factory()->create([
            'id' => 6,
            'name' => 'Principal',
            'description' => 'School principal with oversight permissions',
        ]);
        // security role
        Role::factory()->create([
            'id' => 7,
            'name' => 'Security',
            'description' => 'Security personnel with access permissions',
        ]);
        // librarian role
        Role::factory()->create([
            'id' => 8,
            'name' => 'Librarian',
            'description' => 'Librarian with resource management permissions',
        ]);
        // counselor role
        Role::factory()->create([
            'id' => 9,
            'name' => 'Counselor',
            'description' => 'Counselor with student support permissions',
        ]);
        // nurse role
        Role::factory()->create([
            'id' => 10,
            'name' => 'Nurse',
            'description' => 'School nurse with health management permissions',
        ]);   
    }
}
