<?php

namespace Database\Factories;

use App\Enums\TeamType;
use App\Models\Shelter;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShelterTeamFactory extends Factory
{
    public function definition(): array
    {
        return [
            'shelter_id' => Shelter::factory(),
            'leader_user_id' => User::factory(),
            'name' => fake()->randomElement(['فريق الحماية', 'فريق النظافة', 'فريق الأنشطة']),
            'type' => fake()->randomElement(TeamType::cases()),
            'members_count' => fake()->numberBetween(2, 3),
            'contact_phone' => fake()->numerify('05########'),
        ];
    }
}