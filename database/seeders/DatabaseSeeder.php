<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Permission;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\PermissionRoleSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
        ]);

        User::factory()->create([
            'name' => 'Kyle McPherson',
            'email' => 'admin@acewebdesign.co.za',
            'password' => bcrypt('password'), // password
        ]);
        User::factory()->count(80)->create();

    }
}
