<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            [
                'name' => 'Alice Johnson',
                'email' => 'alice.johnson@student.edu',
                'courses' => [1, 3, 5], // CS, Calculus, Physics
            ],
            [
                'name' => 'Bob Smith',
                'email' => 'bob.smith@student.edu',
                'courses' => [1, 2, 8], // CS, Data Structures, Database
            ],
            [
                'name' => 'Carol Davis',
                'email' => 'carol.davis@student.edu',
                'courses' => [3, 4, 6], // Calculus, Linear Algebra, Chemistry
            ],
            [
                'name' => 'David Wilson',
                'email' => 'david.wilson@student.edu',
                'courses' => [1, 7], // CS, Engineering
            ],
            [
                'name' => 'Emma Brown',
                'email' => 'emma.brown@student.edu',
                'courses' => [2, 4, 8], // Data Structures, Linear Algebra, Database
            ],
            [
                'name' => 'Frank Miller',
                'email' => 'frank.miller@student.edu',
                'courses' => [5, 6, 7], // Physics, Chemistry, Engineering
            ],
            [
                'name' => 'Grace Lee',
                'email' => 'grace.lee@student.edu',
                'courses' => [1, 3, 4], // CS, Calculus, Linear Algebra
            ],
            [
                'name' => 'Henry Taylor',
                'email' => 'henry.taylor@student.edu',
                'courses' => [2, 5, 8], // Data Structures, Physics, Database
            ],
            [
                'name' => 'Ivy Chen',
                'email' => 'ivy.chen@student.edu',
                'courses' => [6, 7], // Chemistry, Engineering
            ],
            [
                'name' => 'Jack Anderson',
                'email' => 'jack.anderson@student.edu',
                'courses' => [1, 2, 3, 8], // CS, Data Structures, Calculus, Database
            ],
        ];

        foreach ($students as $studentData) {
            $courses = $studentData['courses'];
            unset($studentData['courses']);
            
            $student = \App\Models\Student::create($studentData);
            $student->courses()->attach($courses);
        }
    }
}