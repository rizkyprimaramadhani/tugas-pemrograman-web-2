<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lecturer;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lecturers = Lecturer::all();

        Course::factory()->count(20)->make()->each(function ($course) use ($lecturers) {
            $course->lecturer_id = $lecturers->random()->id;
            $course->save();
        });
    }
}