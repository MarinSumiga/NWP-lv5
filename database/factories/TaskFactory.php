<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'naziv_rada' => $this->faker->sentence(3),
            'naziv_rada_eng' => $this->faker->sentence(3),
            'zadatak_rada' => $this->faker->paragraph(),
            'tip_studija' => $this->faker->randomElement(['stručni', 'preddiplomski', 'diplomski']),
            'nastavnik_id' => \App\Models\User::factory(),
        ];
    }
}
