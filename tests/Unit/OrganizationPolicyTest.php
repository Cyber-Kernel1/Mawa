<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use App\Models\Organization;
use App\Models\User;
use App\Policies\OrganizationPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_suspend_approved_organization(): void
    {
        $admin = User::factory()->admin()->create();
        $organization = Organization::factory()->approved()->create();

        $this->assertTrue((new OrganizationPolicy())->suspend($admin, $organization));
    }

    public function test_admin_cannot_suspend_pending_organization(): void
    {
        $admin = User::factory()->admin()->create();
        $organization = Organization::factory()->create();

        $this->assertFalse((new OrganizationPolicy())->suspend($admin, $organization));
    }

    public function test_shelter_manager_cannot_approve_organization(): void
    {
        $shelter = \App\Models\Shelter::factory()->create();

        $manager = User::factory()->create([
            'role' => UserRole::ShelterManager,
            'shelter_id' => $shelter->id,
        ]);

        $organization = Organization::factory()->create();

        $this->assertFalse((new OrganizationPolicy())->approve($manager, $organization));
    }
}