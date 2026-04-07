<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Level;
class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run()
    {
        Level::insert([
            ['name' => '100'],
            ['name' => '200'],
            ['name' => '300'],
            ['name' => '400'],
        ]);
    }
}
