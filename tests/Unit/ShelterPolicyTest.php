<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use App\Models\Shelter;
use App\Models\User;
use App\Policies\ShelterPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShelterPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_shelter_manager_cannot_disable_own_shelter(): void
    {
        $shelter = Shelter::factory()->create();

        $manager = User::factory()->create([
            'role' => UserRole::ShelterManager,
            'shelter_id' => $shelter->id,
        ]);

        $this->assertFalse((new ShelterPolicy())->disable($manager, $shelter));
    }

    public function test_shelter_manager_can_update_own_shelter(): void
    {
        $shelter = Shelter::factory()->create();

        $manager = User::factory()->create([
            'role' => UserRole::ShelterManager,
            'shelter_id' => $shelter->id,
        ]);

        $this->assertTrue((new ShelterPolicy())->update($manager, $shelter));
    }

    public function test_shelter_manager_cannot_update_another_shelter(): void
    {
        $shelterA = Shelter::factory()->create();
        $shelterB = Shelter::factory()->create();

        $managerA = User::factory()->create([
            'role' => UserRole::ShelterManager,
            'shelter_id' => $shelterA->id,
        ]);

        $this->assertFalse((new ShelterPolicy())->update($managerA, $shelterB));
    }
}