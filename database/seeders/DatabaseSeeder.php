<?php

namespace Database\Seeders;

use App\Models\Dentist;
use App\Models\Patient;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Dentist::create(['name' => 'Dra. Ana Martínez', 'specialty' => 'Odontología general']);
        Dentist::create(['name' => 'Dr. Luis Hernández', 'specialty' => 'Ortodoncia']);

        Patient::create(['name' => 'Paciente de Prueba', 'email' => 'paciente@example.com', 'phone' => '9981234567']);
    }
}
