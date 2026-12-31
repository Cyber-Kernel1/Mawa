<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use App\Models\Shelter;
use App\Models\ShelterTeam;
use App\Models\User;
use App\Policies\ShelterTeamPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShelterTeamPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_shelter_manager_can_update_own_shelter_team(): void
    {
        $shelter = Shelter::factory()->create();

        $manager = User::factory()->create([
            'role' => UserRole::ShelterManager,
            'shelter_id' => $shelter->id,
        ]);

        $leader = User::factory()->create([
            'role' => UserRole::TeamLeader,
            'shelter_id' => $shelter->id,
        ]);

        $team = ShelterTeam::factory()->create([
            'shelter_id' => $shelter->id,
            'leader_user_id' => $leader->id,
        ]);

        $this->assertTrue((new ShelterTeamPolicy())->update($manager, $team));
    }

    public function test_shelter_manager_cannot_update_another_shelter_team(): void
    {
        $shelterA = Shelter::factory()->create();
        $shelterB = Shelter::factory()->create();

        $managerA = User::factory()->create([
            'role' => UserRole::ShelterManager,
            'shelter_id' => $shelterA->id,
        ]);

        $leaderB = User::factory()->create([
            'role' => UserRole::TeamLeader,
            'shelter_id' => $shelterB->id,
        ]);

        $teamB = ShelterTeam::factory()->create([
            'shelter_id' => $shelterB->id,
            'leader_user_id' => $leaderB->id,
        ]);

        $this->assertFalse((new ShelterTeamPolicy())->update($managerA, $teamB));
    }

    public function test_team_leader_cannot_update_own_team_configuration(): void
    {
        $shelter = Shelter::factory()->create();

        $leader = User::factory()->create([
            'role' => UserRole::TeamLeader,
            'shelter_id' => $shelter->id,
        ]);

        $team = ShelterTeam::factory()->create([
            'shelter_id' => $shelter->id,
            'leader_user_id' => $leader->id,
        ]);

        $this->assertFalse((new ShelterTeamPolicy())->update($leader, $team));
    }
}