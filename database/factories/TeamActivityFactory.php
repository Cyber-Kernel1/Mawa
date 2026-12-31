<?php

namespace Database\Factories;

use App\Enums\ActivityStatus;
use App\Models\ShelterTeam;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeamActivityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'shelter_team_id' => ShelterTeam::factory(),
            'created_by' => User::factory(),
            'title' => fake()->sentence(3),
            'activity_date' => fake()->dateTimeBetween('now', '+30 days')->format('Y-m-d'),
            'activity_time' => fake()->time('H:i:s'),
            'location' => fake()->address(),
            'status' => ActivityStatus::Scheduled,
            'participants_count' => fake()->numberBetween(5, 50),
        ];
    }
}
