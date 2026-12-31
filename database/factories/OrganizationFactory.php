<?php

namespace Database\Factories;

use App\Enums\OrganizationStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrganizationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'phone_official' => fake()->numerify('05########'),
            'status' => OrganizationStatus::Pending,
            'status_reason' => null,
            'status_changed_at' => null,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => OrganizationStatus::Approved,
            'status_changed_at' => now(),
        ]);
    }
}