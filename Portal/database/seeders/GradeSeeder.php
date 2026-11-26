<?php

namespace Database\Seeders;

use App\Models\Grade;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        Grade::create(['student_id' => 2, 'course_id' => 1, 'grade' => 19]);
        Grade::create(['student_id' => 1, 'course_id' => 2, 'grade' => 11]);
        Grade::create(['student_id' => 3, 'course_id' => 3, 'grade' => 20]);
    }
}