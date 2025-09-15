<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class RolesAndUsersSeeder extends Seeder
{
    public function run()
    {
        // Create roles
        $hodRole = Role::create(['name' => 'hod']);
        $nurseRole = Role::create(['name' => 'nurse']);
        $studentRole = Role::create(['name' => 'student']);

        // Create HOD (Admin)
        $hod = User::create([
            'name' => 'HOD Admin',
            'email' => 'hod@example.com',
            'password' => Hash::make('password'),
        ]);
        $hod->assignRole($hodRole);

        // Create sample Nurse
        $nurse = User::create([
            'name' => 'Nurse One',
            'email' => 'nurse@example.com',
            'password' => Hash::make('password'),
        ]);
        $nurse->assignRole($nurseRole);

        // Create sample Student
        $student = User::create([
            'name' => 'Student One',
            'email' => 'student@example.com',
            'password' => Hash::make('password'),
        ]);
        $student->assignRole($studentRole);
    }
}
