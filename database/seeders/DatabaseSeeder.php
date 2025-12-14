<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@edugrade.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Professor User
        $professor = User::create([
            'name' => 'Prof. John Doe',
            'email' => 'professor@edugrade.com',
            'password' => Hash::make('password'),
            'role' => 'professor',
        ]);

        // Create Sample Students
        Student::create([
            'student_id' => '2021-00001',
            'first_name' => 'Juan',
            'middle_name' => 'Cruz',
            'last_name' => 'Dela Cruz',
            'email' => 'juan.delacruz@student.com',
            'course' => 'BS Computer Science',
            'year_level' => 3,
        ]);

        Student::create([
            'student_id' => '2021-00002',
            'first_name' => 'Maria',
            'middle_name' => 'Santos',
            'last_name' => 'Garcia',
            'email' => 'maria.garcia@student.com',
            'course' => 'BS Information Technology',
            'year_level' => 2,
        ]);

        // Create Sample Subject
        Subject::create([
            'subject_code' => 'CS101',
            'subject_name' => 'Introduction to Programming',
            'description' => 'Basic programming concepts and fundamentals',
            'units' => 3,
            'professor_id' => $professor->id,
        ]);

        Subject::create([
            'subject_code' => 'IT102',
            'subject_name' => 'Web Development',
            'description' => 'Web programming using modern frameworks',
            'units' => 3,
            'professor_id' => $professor->id,
        ]);
    }
}