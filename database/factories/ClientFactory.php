<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'industry' => fake()->randomElement(['Tech', 'Finance', 'Health', 'Education']),
            'status' => fake()->randomElement(['active', 'inactive']),
        ];
    }
}
