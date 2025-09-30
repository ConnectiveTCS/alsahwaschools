<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Permission;
use App\Models\Student;
use App\Models\SchoolParent;
use App\Models\Teacher;
use App\Models\ParentStudent;
use App\Models\PersonalInfo;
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

        $adminUser = User::factory()->create([
            'name' => 'Kyle McPherson',
            'email' => 'admin@acewebdesign.co.za',
            'password' => bcrypt('password'), // password
        ]);
        $adminUser->roles()->sync([1]); // Assign 'Admin' role to the user
        $staffAdmin = User::factory()->create([
            'name' => 'Staff Admin',
            'email' => 'staff@acewebdesign.co.za',
            'password' => bcrypt('password'), // password
        ]);
        $staffAdmin->roles()->sync([5]); // Assign 'Admin' role to the user

        // Create student users and their corresponding Student records
        $userStudents = User::factory()->count(40)->create();
        $userStudents->each(function ($u) {
            $u->roles()->sync([3]); // Assign 'Student' role to each user
            // Create corresponding PersonalInfo and Student record
            $personalInfo = PersonalInfo::factory()->create();
            Student::create([
                'user_id' => $u->id,
                'personal_info_id' => $personalInfo->id
            ]);
        });

        // Create parent users and their corresponding SchoolParent records
        $userParents = User::factory()->count(20)->create();
        $userParents->each(function ($u) {
            $u->roles()->sync([4]); // Assign 'Parent' role to each user
            // Create corresponding PersonalInfo and SchoolParent record
            $personalInfo = PersonalInfo::factory()->create();
            SchoolParent::create([
                'user_id' => $u->id,
                'personal_info_id' => $personalInfo->id
            ]);
        });

        // Create parent-student relationships
        $userParents->each(function ($u) {
            // Get the SchoolParent record for this user
            $schoolParent = $u->schoolParent;
            if ($schoolParent) {
                // Each parent is linked to 1-3 students
                $students = Student::inRandomOrder()->take(rand(1, 3))->get();
                foreach ($students as $student) {
                    ParentStudent::create([
                        'parent_id' => $schoolParent->id,
                        'student_id' => $student->id
                    ]);
                }
            }
        });

        // Create teacher users and their corresponding Teacher records
        $userTeachers = User::factory()->count(10)->create();
        $userTeachers->each(function ($u) {
            $u->roles()->sync([2]); // Assign 'Teacher' role to each user
            // Create corresponding PersonalInfo and Teacher record
            $personalInfo = PersonalInfo::factory()->create();
            Teacher::create([
                'user_id' => $u->id,
                'personal_info_id' => $personalInfo->id
            ]);
        });
    }
}
