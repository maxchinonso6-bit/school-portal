<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Level;
use App\Models\Semester;

class CourseSeeder extends Seeder
{
    public function run(): void
{
    $levels = [
        '100' => 100,
        '200' => 200,
    ];

    $departments = ['CSC', 'MTH', 'PHY'];

    foreach ($levels as $levelName => $levelNumber) {

        $level = Level::where('name', $levelName)->first();

        if (!$level) {
            throw new \Exception("Level {$levelName} not found.");
        }
        for ($i = 1; $i <= 5; $i++) {

            $dept = $departments[$i % count($departments)];
            $code = $dept . ($levelNumber + $i);

            Course::create([
                'code' => $code,
                'title' => $dept . ' Course ' . $i,
                'units' => 3,
                'level_id' => $level->id,
            ]);
        }
    }
}
}
