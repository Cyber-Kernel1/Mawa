<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use App\Models\Shelter;
use App\Models\User;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_shelter_manager_cannot_disable_user_from_another_shelter(): void
    {
        $shelterA = Shelter::factory()->create();
        $shelterB = Shelter::factory()->create();

        $managerA = User::factory()->create([
            'role' => UserRole::ShelterManager,
            'shelter_id' => $shelterA->id,
        ]);

        $guardB = User::factory()->create([
            'role' => UserRole::Guard,
            'shelter_id' => $shelterB->id,
        ]);

        $this->assertFalse((new UserPolicy())->disable($managerA, $guardB));
    }

    public function test_shelter_manager_can_disable_user_from_own_shelter(): void
    {
        $shelter = Shelter::factory()->create();

        $manager = User::factory()->create([
            'role' => UserRole::ShelterManager,
            'shelter_id' => $shelter->id,
        ]);

        $guard = User::factory()->create([
            'role' => UserRole::Guard,
            'shelter_id' => $shelter->id,
        ]);

        $this->assertTrue((new UserPolicy())->disable($manager, $guard));
    }

    public function test_admin_can_disable_any_user(): void
    {
        $shelter = Shelter::factory()->create();

        $admin = User::factory()->create([
            'role' => UserRole::Admin,
            'shelter_id' => null,
        ]);

        $guard = User::factory()->create([
            'role' => UserRole::Guard,
            'shelter_id' => $shelter->id,
        ]);

        $this->assertTrue((new UserPolicy())->disable($admin, $guard));
    }
}