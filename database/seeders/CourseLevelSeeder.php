<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Level;
use Illuminate\Database\Seeder;

class CourseLevelSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            'General English' => ['Beginner', 'Pre-Intermediate', 'Intermediate', 'Upper-Intermediate', 'Advanced'],
            'Khmer Literacy' => ['Level 1', 'Level 2', 'Level 3'],
            'Computer Science' => ['Foundations', 'Web Development', 'Data Science'],
        ];

        foreach ($courses as $courseName => $levels) {
            $course = Course::updateOrCreate(
                ['name' => $courseName],
                ['status' => 'active', 'description' => $courseName.' track'],
            );

            foreach ($levels as $i => $name) {
                Level::updateOrCreate(
                    ['course_id' => $course->id, 'name' => $name],
                    ['sort_order' => $i + 1],
                );
            }
        }
    }
}
