<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        Course::create(['name' => 'Programação', 'program_id' => 1]);
        Course::create(['name' => 'Anatomia', 'program_id' => 2]);
        Course::create(['name' => 'Fitotecnia', 'program_id' => 3]);
    }
}