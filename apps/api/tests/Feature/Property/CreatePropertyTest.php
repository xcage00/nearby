<?php

declare(strict_types=1);

namespace Tests\Feature\Property;

use App\Enums\RoleName;
use App\Enums\UserStatus;
use App\Models\Organization;
use App\Models\OrganizationMember;
use App\Models\Property;
use App\Models\RoleAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreatePropertyTest extends TestCase
{
    use RefreshDatabase;

    private function makeProvider(): array
    {
        $user = User::factory()->create(['status' => UserStatus::Active->value]);
        RoleAssignment::create([
            'user_id' => $user->id,
            'role_name' => RoleName::ProviderOwner->value,
        ]);
        $org = Organization::create([
            'name' => 'Provider Org',
            'slug' => 'provider-org-' . uniqid(),
            'type' => 'accommodation',
            'owner_user_id' => $user->id,
        ]);
        OrganizationMember::create([
            'organization_id' => $org->id,
            'user_id' => $user->id,
            'role' => 'owner',
        ]);
        return [$user, $org];
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Nyungwe Forest Lodge',
            'category' => 'guesthouse',
            'description' => 'A peaceful lodge at the edge of Nyungwe Forest with scenic views.',
            'address_line' => 'Nyungwe Forest Road',
            'city' => 'Nyamagabe',
            'region' => 'Southern Province',
            'country_code' => 'RW',
            'base_price_rwf' => 75000,
            'latitude' => -2.4667,
            'longitude' => 29.2500,
            'max_guests_per_unit' => 2,
            'house_rules' => 'No smoking indoors.',
            'check_in_info' => 'From 14:00.',
            'check_out_info' => 'By 11:00.',
            'cancellation_policy' => 'moderate',
        ], $overrides);
    }

    public function test_requires_authentication(): void
    {
        $this->postJson('/api/v1/provider/properties', $this->validPayload())
            ->assertStatus(401);
    }

    public function test_requires_provider_role(): void
    {
        $user = User::factory()->create();
        RoleAssignment::create([
            'user_id' => $user->id,
            'role_name' => RoleName::Customer->value,
        ]);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/provider/properties', $this->validPayload())
            ->assertStatus(403)
            ->assertJsonPath('message', 'You are not authorized to create properties.');
    }

    public function test_requires_organization_membership(): void
    {
        $user = User::factory()->create();
        RoleAssignment::create([
            'user_id' => $user->id,
            'role_name' => RoleName::ProviderOwner->value,
        ]);
        // No org created.

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/provider/properties', $this->validPayload())
            ->assertStatus(403)
            ->assertJsonPath('message', 'You must own or manage an organization to create properties.');
    }

    public function test_successful_creation_returns_draft_property(): void
    {
        [$user, $org] = $this->makeProvider();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/provider/properties', $this->validPayload());

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Nyungwe Forest Lodge')
            ->assertJsonPath('data.status', 'draft')
            ->assertJsonPath('data.organization_public_id', $org->public_id)
            ->assertJsonStructure([
                'data' => ['public_id', 'slug', 'name', 'category', 'status', 'city', 'country_code', 'base_price_rwf', 'organization_public_id', 'created_at'],
            ]);

        $this->assertDatabaseHas('properties', [
            'name' => 'Nyungwe Forest Lodge',
            'slug' => 'nyungwe-forest-lodge',
            'status' => 'draft',
            'organization_id' => $org->id,
        ]);

        // Draft property must not appear in public list.
        $list = $this->getJson('/api/v1/properties');
        $list->assertOk();
        $this->assertNotContains(
            'Nyungwe Forest Lodge',
            collect($list->json('data'))->pluck('name')->all()
        );
    }

    public function test_slug_collision_appends_suffix(): void
    {
        [$user, $org] = $this->makeProvider();

        Property::create([
            'organization_id' => $org->id,
            'name' => 'Nyungwe Forest Lodge',
            'slug' => 'nyungwe-forest-lodge',
            'category' => 'guesthouse',
            'status' => 'draft',
            'description' => 'Existing property.',
            'address_line' => 'Somewhere',
            'city' => 'Nyamagabe',
            'country_code' => 'RW',
            'base_price_rwf' => 50000,
        ]);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/provider/properties', $this->validPayload())
            ->assertStatus(201)
            ->assertJsonPath('data.slug', 'nyungwe-forest-lodge-2');
    }

    public function test_validation_rejects_missing_required_fields(): void
    {
        [$user] = $this->makeProvider();

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/provider/properties', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'category', 'description', 'address_line', 'city', 'base_price_rwf']);
    }

    public function test_validation_rejects_invalid_category(): void
    {
        [$user] = $this->makeProvider();

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/provider/properties', $this->validPayload(['category' => 'palace']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['category']);
    }

    public function test_validation_rejects_invalid_coordinates(): void
    {
        [$user] = $this->makeProvider();

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/provider/properties', $this->validPayload([
                'latitude' => 95,
                'longitude' => 200,
            ]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['latitude', 'longitude']);
    }

    public function test_validation_rejects_inverted_stay_range(): void
    {
        [$user] = $this->makeProvider();

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/provider/properties', $this->validPayload([
                'min_stay_nights' => 10,
                'max_stay_nights' => 3,
            ]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['max_stay_nights']);
    }
}
