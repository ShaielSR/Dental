<?php

namespace Database\Factories;

use App\Models\Dentist;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Dentist> */
class DentistFactory extends Factory
{
    protected $model = Dentist::class;

    public function definition(): array
    {
        return [
            'name' => 'Dr. ' . fake()->name(),
            'specialty' => fake()->randomElement(['Ortodoncia', 'Endodoncia', 'Odontología general']),
        ];
    }
}
