<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Furniture & Classroom',
            'Electrical',
            'Internet & Wi-Fi',
            'Washroom & Cleaning',
            'Doors & Windows',
            'Plumbing',
            'Laboratory Equipment',
            'Other',
        ] as $name) {
            Category::firstOrCreate(['name' => $name], ['is_active' => true]);
        }

        // Demo accounts are only seeded in non-production environments.
        if (app()->environment('production')) {
            return;
        }

        User::updateOrCreate(['email' => 'admin@campuscare.test'], [
            'name' => 'CampusCare Admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::updateOrCreate(['email' => 'staff@campuscare.test'], [
            'name' => 'Maintenance Staff',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'is_active' => true,
        ]);

        User::updateOrCreate(['email' => 'student@campuscare.test'], [
            'name' => 'Demo Student',
            'password' => Hash::make('password'),
            'role' => 'student',
            'student_id' => 'STU-1001',
            'is_active' => true,
        ]);
    }
}
