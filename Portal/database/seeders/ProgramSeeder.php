<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        Program::create(['name' => 'Engenharia Informática', 'acronym' => 'EI']);
        Program::create(['name' => 'Enfermagem', 'acronym' => 'ENF']);
        Program::create(['name' => 'Agronomia', 'acronym' => 'AGR']);
    }
}