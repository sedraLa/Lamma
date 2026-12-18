<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SanctumTokenTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_bearer_token_accesses_protected_endpoint(): void
    {
        $user  = User::factory()->create();
        $token = $user->createToken('test-device')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept'        => 'application/json',
        ])->getJson('/api/v1/communities');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data', 'meta']);
    }

    public function test_invalid_bearer_token_returns_401(): void
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer invalid-token-value',
            'Accept'        => 'application/json',
        ])->getJson('/api/v1/communities');

        $response->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_missing_token_returns_401(): void
    {
        $response = $this->getJson('/api/v1/communities');

        $response->assertStatus(401)
            ->assertJsonPath('success', false);
    }
}
