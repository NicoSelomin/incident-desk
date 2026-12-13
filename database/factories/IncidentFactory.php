<?php

namespace Database\Factories;

use App\Models\Incident;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Incident>
 */
class IncidentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'assigned_to' => null,
            'titre' => fake()->sentence(5),
            'description' => fake()->paragraph(),
            'priorite' => fake()->randomElement(['low', 'medium', 'high', 'critical']),
            'statut' => 'open',
            'resolved_at' => null,
        ];
    }
}
