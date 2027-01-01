<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use App\Models\Shelter;
use App\Models\ShelterTeam;
use App\Models\TeamActivity;
use App\Models\User;
use App\Policies\TeamActivityPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamActivityPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_team_leader_can_update_own_team_activity(): void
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

        $activity = TeamActivity::factory()->create([
            'shelter_team_id' => $team->id,
            'created_by' => $leader->id,
        ]);

        $this->assertTrue((new TeamActivityPolicy())->update($leader, $activity));
    }

    public function test_team_leader_cannot_update_another_team_activity(): void
    {
        $shelter = Shelter::factory()->create();

        $leaderA = User::factory()->create([
            'role' => UserRole::TeamLeader,
            'shelter_id' => $shelter->id,
        ]);

        $teamA = ShelterTeam::factory()->create([
            'shelter_id' => $shelter->id,
            'leader_user_id' => $leaderA->id,
        ]);

        $leaderB = User::factory()->create([
            'role' => UserRole::TeamLeader,
            'shelter_id' => $shelter->id,
        ]);

        $teamB = ShelterTeam::factory()->create([
            'shelter_id' => $shelter->id,
            'leader_user_id' => $leaderB->id,
        ]);

        $activityB = TeamActivity::factory()->create([
            'shelter_team_id' => $teamB->id,
            'created_by' => $leaderB->id,
        ]);

        $this->assertFalse((new TeamActivityPolicy())->update($leaderA, $activityB));
    }

    public function test_shelter_manager_cannot_update_team_activity(): void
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

        $activity = TeamActivity::factory()->create([
            'shelter_team_id' => $team->id,
            'created_by' => $leader->id,
        ]);

        $this->assertFalse((new TeamActivityPolicy())->update($manager, $activity));
    }
}
