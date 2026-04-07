<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Semester;

class SemesterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */


    public function run()
    {
        Semester::insert([
            ['name' => 'First'],
            ['name' => 'Second'],
        ]);
    }
}
