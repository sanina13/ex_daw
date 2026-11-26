<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::create(['name' => 'Rui', 'number' => 20331, 'email' => '20331@stu.ipbeja.pt', 'program_id' => 2]);
        Student::create(['name' => 'Manuela', 'number' => 21331, 'email' => '21331@stu.ipbeja.pt', 'program_id' => 1]);
        Student::create(['name' => 'Luna', 'number' => 20131, 'email' => '20131@stu.ipbeja.pt', 'program_id' => 3]);
    }
}