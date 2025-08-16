<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfessorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $professors = [
            [
                'name' => 'Dr. John Smith',
                'email' => 'john.smith@university.edu',
                'department' => 'Computer Science',
            ],
            [
                'name' => 'Dr. Sarah Johnson',
                'email' => 'sarah.johnson@university.edu',
                'department' => 'Mathematics',
            ],
            [
                'name' => 'Dr. Michael Brown',
                'email' => 'michael.brown@university.edu',
                'department' => 'Physics',
            ],
            [
                'name' => 'Dr. Lisa Davis',
                'email' => 'lisa.davis@university.edu',
                'department' => 'Chemistry',
            ],
            [
                'name' => 'Dr. Robert Wilson',
                'email' => 'robert.wilson@university.edu',
                'department' => 'Engineering',
            ],
        ];

        foreach ($professors as $professor) {
            \App\Models\Professor::create($professor);
        }
    }
}
