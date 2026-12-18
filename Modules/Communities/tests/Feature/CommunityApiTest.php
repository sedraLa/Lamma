<?php

namespace Modules\Communities\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Communities\Models\Community;
use Modules\Communities\Models\CommunityMembership;
use Tests\TestCase;

class CommunityApiTest extends TestCase
{
    use RefreshDatabase;

    private function makeOrganizer(): array
    {
        $suffix    = uniqid();
        $user      = User::factory()->create();
        $community = Community::create([
            'name'       => 'Community ' . $suffix,
            'slug'       => 'community-' . $suffix,
            'city'       => 'Damascus',
            'created_by' => $user->id,
        ]);
        CommunityMembership::create([
            'community_id' => $community->id,
            'user_id'      => $user->id,
            'role'         => 'organizer',
            'status'       => 'active',
            'joined_at'    => now(),
        ]);
        return [$user, $community];
    }

    public function test_index_returns_paginated_communities(): void
    {
        $user = User::factory()->create();
        $this->makeOrganizer();

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/communities');

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'message',
                'data'  => [['id', 'name', 'slug', 'city']],
                'meta'  => ['current_page', 'last_page', 'per_page', 'total'],
            ])
            ->assertJsonPath('success', true);
    }

    public function test_show_returns_community_resource(): void
    {
        [$user, $community] = $this->makeOrganizer();

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/communities/' . $community->id);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $community->id)
            ->assertJsonPath('data.name', $community->name)
            ->assertJsonPath('data.creator.id', $user->id);
    }

    public function test_store_creates_community(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/communities', [
                'name' => 'New Community',
                'city' => 'Aleppo',
            ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'New Community');

        $this->assertDatabaseHas('communities', ['name' => 'New Community']);
    }

    public function test_store_validates_required_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/communities', []);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['name', 'city']]);
    }

    public function test_unauthenticated_request_returns_401(): void
    {
        $response = $this->getJson('/api/v1/communities');

        $response->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_destroy_forbidden_for_non_organizer(): void
    {
        [, $community] = $this->makeOrganizer();
        $other         = User::factory()->create();

        $response = $this->actingAs($other, 'sanctum')
            ->deleteJson('/api/v1/communities/' . $community->id);

        $response->assertStatus(403)
            ->assertJsonPath('success', false);
    }

    public function test_no_sensitive_fields_exposed(): void
    {
        $user = User::factory()->create();
        $this->makeOrganizer();

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/communities');

        $response->assertOk();

        $json = $response->json('data');
        foreach ($json as $item) {
            $this->assertArrayNotHasKey('password', $item);
            $this->assertArrayNotHasKey('remember_token', $item);
        }
    }
}
