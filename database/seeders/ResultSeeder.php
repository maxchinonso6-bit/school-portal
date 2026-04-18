<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Course;
use App\Models\Result;
use App\Models\Semester;

class ResultSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::all();

        if ($students->isEmpty()) {
            throw new \Exception("No students found. Run StudentSeeder first.");
        }

        $semester = \App\Models\Semester::first();

        if (!$semester) {
            throw new \Exception("No semester found. Run SemesterSeeder first.");
        }

        foreach ($students as $student) {

            $courses = Course::where('level_id', $student->level_id)->get();

            if ($courses->isEmpty()) {
                continue;
            }

            foreach ($courses as $course) {

                Result::create([
                    'student_id' => $student->id,
                    'course_id' => $course->id,
                    'semester_id' => $semester->id,
                    'score' => rand(40, 100),
                ]);
            }
        }
    }
}