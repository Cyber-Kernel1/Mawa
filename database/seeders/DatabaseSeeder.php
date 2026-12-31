<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Organization;
use App\Models\Shelter;
use App\Models\ShelterTeam;
use App\Models\TeamActivity;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. الجهات والمراكز (لا تعتمد على شي)
        Organization::factory()->approved()->create();
        $shelters = Shelter::factory()->count(2)->create();

        // 2. الأدمن (بدون مركز)
        User::factory()->admin()->create([
            'email' => 'admin@mawa.test',
        ]);

        // 3. مدير لكل مركز، وفريق مع رئيسه
        foreach ($shelters as $shelter) {
            $manager = User::factory()->create([
                'role' => UserRole::ShelterManager,
                'shelter_id' => $shelter->id,
                'email' => 'manager' . $shelter->id . '@mawa.test',
            ]);

            $team = ShelterTeam::factory()->create([
                'shelter_id' => $shelter->id,
                'leader_user_id' => $manager->id,
            ]);

            TeamActivity::factory()->create([
                'shelter_team_id' => $team->id,
                'created_by' => $manager->id,
            ]);
        }
    }
}