<?php

namespace Database\Factories;

use App\Enums\Region;
use App\Enums\ShelterStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShelterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'مركز ' . fake()->city(),
            'region' => fake()->randomElement(Region::cases()),
            'capacity' => fake()->numberBetween(50, 300),
            'services' => fake()->randomElements(['water', 'electricity', 'clinic', 'kitchen', 'bathrooms'], 3),
            'phone_contact' => fake()->numerify('05########'),
            'status' => ShelterStatus::Active,
            'occupancy_confirmed_at' => now(),
        ];
    }
}