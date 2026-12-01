<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Enums\RoleName;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_registers_a_user_and_returns_a_token(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Alice Test',
            'email' => 'alice@example.test',
            'phone' => '+250788000001',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'user' => ['public_id', 'name', 'email', 'phone', 'status', 'locale', 'timezone'],
                    'token',
                ],
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'alice@example.test',
            'phone' => '+250788000001',
            'status' => UserStatus::Active->value,
        ]);

        $user = User::where('email', 'alice@example.test')->firstOrFail();
        $this->assertNotNull($user->public_id);
        $this->assertTrue($user->hasRole(RoleName::Customer));
        $this->assertTrue(Hash::check('Password123!', $user->password));
        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_register_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'dup@example.test']);

        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Bob',
            'email' => 'dup@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_register_rejects_duplicate_phone(): void
    {
        User::factory()->create([
            'email' => 'a@example.test',
            'phone' => '+250788000002',
        ]);

        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Bob',
            'email' => 'b@example.test',
            'phone' => '+250788000002',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['phone']);
    }

    public function test_register_rejects_short_password(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Bob',
            'email' => 'bob@example.test',
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    public function test_register_rejects_mismatched_password_confirmation(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Bob',
            'email' => 'bob@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'DifferentPass123!',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    public function test_register_requires_name_email_password(): void
    {
        $response = $this->postJson('/api/v1/auth/register', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_registered_user_can_use_token_to_access_me_endpoint(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Alice',
            'email' => 'alice@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertStatus(201);

        $token = $response->json('data.token');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.user.email', 'alice@example.test')
            ->assertJsonPath('data.roles', ['customer']);
    }
}
