<?php

namespace Database\Factories;

use App\Models\Resource;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<resource>
 */
class ResourceFactory extends Factory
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
            'name' => fake()->unique()->slug(2),
            'description' => fake()->optional()->sentence(),
            'provider' => fake()->randomElement(['aws', 'gcp', 'azure', 'oracle', 'ibm']),
            'region' => fake()->randomElement(['eu-central-1', 'us-east-1', 'europe-west3', 'westeurope']),
            'os' => fake()->randomElement(['Ubuntu 24.04 LTS', 'Debian 12', 'Rocky Linux 9', 'Alpine 3.20']),
            'cpu_cores' => fake()->randomElement([1, 2, 4, 8, 16]),
            'memory_mb' => fake()->randomElement([512, 1024, 2048, 4096, 8192, 16384]),
            'storage_gb' => fake()->randomElement([20, 50, 100, 250, 500]),
            'type' => fake()->randomElement(['vm', 'database', 'storage']),
            'status' => 'running',
        ];
    }

    public function stopped(): static
    {
        return $this->state(fn () => ['status' => 'stopped']);
    }

    public function terminated(): static
    {
        return $this->state(fn () => ['status' => 'terminated']);
    }
}
