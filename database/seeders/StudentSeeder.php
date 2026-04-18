<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Level;
use App\Models\User;

class StudentSeeder extends Seeder
{

public function run(): void
{
    $level100 = Level::where('name', '100')->first();
    $level200 = Level::where('name', '200')->first();

    if (!$level100 || !$level200) {
        throw new \Exception("Levels not found.");
    }

    // 3 students in 100 level
    for ($i = 1; $i <= 3; $i++) {

        $user = User::factory()->create();

        Student::create([
            'user_id' => $user->id,
            'matric_number' => 'MAT100' . rand(100, 999),
            'level_id' => $level100->id,
        ]);
    }

    // 2 students in 200 level
    for ($i = 1; $i <= 2; $i++) {

        $user = User::factory()->create();

        Student::create([
            'user_id' => $user->id,
            'matric_number' => 'MAT200' . rand(100, 999),
            'level_id' => $level200->id,
        ]);
    }
}
}