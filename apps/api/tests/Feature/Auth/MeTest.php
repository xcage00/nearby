<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Enums\RoleName;
use App\Models\Organization;
use App\Models\OrganizationMember;
use App\Models\RoleAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MeTest extends TestCase
{
    use RefreshDatabase;

    public function test_me_requires_auth(): void
    {
        $this->getJson('/api/v1/auth/me')->assertStatus(401);
    }

    public function test_me_returns_user_roles_and_organizations(): void
    {
        $user = User::factory()->create(['email' => 'me@example.test']);
        RoleAssignment::create([
            'user_id' => $user->id,
            'role_name' => RoleName::Customer->value,
        ]);
        RoleAssignment::create([
            'user_id' => $user->id,
            'role_name' => RoleName::ProviderOwner->value,
        ]);

        $org = Organization::create([
            'name' => 'Me Hotel',
            'slug' => 'me-hotel-' . uniqid(),
            'type' => 'accommodation',
            'owner_user_id' => $user->id,
        ]);
        OrganizationMember::create([
            'organization_id' => $org->id,
            'user_id' => $user->id,
            'role' => 'owner',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/auth/me');

        $response->assertOk()
            ->assertJsonPath('data.user.email', 'me@example.test')
            ->assertJsonCount(2, 'data.roles')
            ->assertJsonCount(1, 'data.organizations')
            ->assertJsonPath('data.organizations.0.name', 'Me Hotel')
            ->assertJsonPath('data.organizations.0.role', 'owner');
    }

    public function test_me_excludes_revoked_roles(): void
    {
        $user = User::factory()->create();
        RoleAssignment::create([
            'user_id' => $user->id,
            'role_name' => RoleName::Customer->value,
            'revoked_at' => now(),
        ]);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonCount(0, 'data.roles');
    }
}
