<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course; 

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'name' => 'Introduction to Computer Science',
                'description' => 'Basic programming concepts and computational thinking',
                'professor_id' => 1, // Dr. John Smith
            ],
            [
                'name' => 'Data Structures and Algorithms',
                'description' => 'Advanced programming concepts, data structures, and algorithm analysis',
                'professor_id' => 1, // Dr. John Smith
            ],
            [
                'name' => 'Calculus I',
                'description' => 'Differential calculus with applications',
                'professor_id' => 2, // Dr. Sarah Johnson
            ],
            [
                'name' => 'Linear Algebra',
                'description' => 'Vectors, matrices, and linear transformations',
                'professor_id' => 2, // Dr. Sarah Johnson
            ],
            [
                'name' => 'Physics I: Mechanics',
                'description' => 'Classical mechanics and motion',
                'professor_id' => 3, // Dr. Michael Brown
            ],
            [
                'name' => 'Organic Chemistry',
                'description' => 'Structure and reactions of organic compounds',
                'professor_id' => 4, // Dr. Lisa Davis
            ],
            [
                'name' => 'Introduction to Engineering',
                'description' => 'Fundamentals of engineering design and problem solving',
                'professor_id' => 5, // Dr. Robert Wilson
            ],
            [
                'name' => 'Database Systems',
                'description' => 'Database design, SQL, and database management systems',
                'professor_id' => 1, // Dr. John Smith
            ],
        ];

        foreach ($courses as $course) {
            \App\Models\Course::create($course);
        }
    }
}
