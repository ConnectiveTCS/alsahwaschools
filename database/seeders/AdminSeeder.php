<?php

namespace Database\Seeders;

use App\Models\RoleUser;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::factory()->create([
            'name' => 'Kyle McPherson',
            'email' => 'admin@acewebdesign.co.za',
            'password' => bcrypt('password'),
        ]);
        RoleUser::factory()->create([
            'user_id' => 1,
            'role_id' => 1,
        ]);
    }
}
