<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_token_for_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.test',
            'password' => 'Password123!',
            'status' => UserStatus::Active->value,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'login@example.test',
            'password' => 'Password123!',
            'device_name' => 'phpunit',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['data' => ['user' => ['public_id', 'email', 'status'], 'token']]);

        $this->assertDatabaseCount('personal_access_tokens', 1);
        $this->assertNotNull($user->fresh()->last_login_at);
    }

    public function test_login_rejects_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'a@example.test',
            'password' => 'Password123!',
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'a@example.test',
            'password' => 'WrongPassword!',
        ])->assertStatus(401);
    }

    public function test_login_rejects_unknown_email(): void
    {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'nobody@example.test',
            'password' => 'Password123!',
        ])->assertStatus(401);
    }

    public function test_login_rejects_suspended_user(): void
    {
        User::factory()->create([
            'email' => 'susp@example.test',
            'password' => 'Password123!',
            'status' => UserStatus::Suspended->value,
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'susp@example.test',
            'password' => 'Password123!',
        ])->assertStatus(403);
    }
}
