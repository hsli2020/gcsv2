<?php

namespace Database\Factories;

use App\Models\ProjectLocation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProjectLocation>
 */
class ProjectLocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'SunE '.fake()->city(),
            'type' => fake()->randomElement(['GroundMount', 'RoofTop']),
            'address1' => fake()->streetAddress(),
            'address2' => fake()->city().', ON '.fake()->bothify('?#? #?#'),
            'lat' => fake()->randomFloat(7, 42.3, 45.6),
            'lng' => fake()->randomFloat(7, -82.0, -74.5),
            'active' => true,
        ];
    }

    /**
     * Mark the project location as inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'active' => false,
        ]);
    }

    /**
     * Mark the project location as a ground-mount site.
     */
    public function groundMount(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'GroundMount',
        ]);
    }

    /**
     * Mark the project location as a rooftop site.
     */
    public function roofTop(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'RoofTop',
        ]);
    }
}
