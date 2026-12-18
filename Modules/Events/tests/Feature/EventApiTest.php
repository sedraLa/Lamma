<?php

namespace Modules\Events\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Communities\Models\Community;
use Modules\Communities\Models\CommunityMembership;
use Modules\Events\Models\Category;
use Modules\Events\Models\Event;
use Tests\TestCase;

class EventApiTest extends TestCase
{
    use RefreshDatabase;

    private function makeOrganizerWithEvent(int $capacity = 10): array
    {
        $suffix    = uniqid();
        $organizer = User::factory()->create();
        $community = Community::create([
            'name'       => 'Community ' . $suffix,
            'slug'       => 'community-' . $suffix,
            'city'       => 'Damascus',
            'created_by' => $organizer->id,
        ]);
        CommunityMembership::create([
            'community_id' => $community->id,
            'user_id'      => $organizer->id,
            'role'         => 'organizer',
            'status'       => 'active',
            'joined_at'    => now(),
        ]);
        $category = Category::create(['name' => 'Tech ' . $suffix, 'slug' => 'tech-' . $suffix]);
        $event = Event::create([
            'community_id' => $community->id,
            'category_id'  => $category->id,
            'created_by'   => $organizer->id,
            'title'        => 'Test Event ' . $suffix,
            'slug'         => 'test-event-' . $suffix,
            'description'  => 'A test event.',
            'type'         => 'in_person',
            'visibility'   => 'public',
            'status'       => 'published',
            'capacity'     => $capacity,
            'location'     => 'Damascus',
            'starts_at'    => now()->addDays(7),
            'ends_at'      => now()->addDays(7)->addHours(2),
        ]);
        return [$organizer, $community, $category, $event];
    }

    public function test_index_returns_paginated_events(): void
    {
        [$organizer] = $this->makeOrganizerWithEvent();

        $response = $this->actingAs($organizer, 'sanctum')
            ->getJson('/api/v1/events');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'data' => [['id', 'title', 'slug', 'status', 'starts_at', 'ends_at', 'community', 'category']],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);
    }

    public function test_show_returns_event_resource(): void
    {
        [$organizer,, , $event] = $this->makeOrganizerWithEvent();

        $response = $this->actingAs($organizer, 'sanctum')
            ->getJson('/api/v1/events/' . $event->id);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $event->id)
            ->assertJsonPath('data.title', $event->title)
            ->assertJsonStructure(['data' => ['community', 'category', 'creator']]);
    }

    public function test_cover_image_returns_url_not_path(): void
    {
        [$organizer,, , $event] = $this->makeOrganizerWithEvent();
        $event->update(['cover_image' => 'events/covers/test.jpg']);

        $response = $this->actingAs($organizer, 'sanctum')
            ->getJson('/api/v1/events/' . $event->id);

        $response->assertOk();
        $coverImage = $response->json('data.cover_image');
        $this->assertNotNull($coverImage);
        $this->assertStringStartsWith('http', $coverImage);
        $this->assertNotSame('events/covers/test.jpg', $coverImage);
    }

    public function test_index_filters_by_status(): void
    {
        [$organizer] = $this->makeOrganizerWithEvent();

        $response = $this->actingAs($organizer, 'sanctum')
            ->getJson('/api/v1/events?status=published');

        $response->assertOk();
        foreach ($response->json('data') as $item) {
            $this->assertSame('published', $item['status']);
        }
    }

    public function test_no_sensitive_fields_in_creator(): void
    {
        [$organizer,, , $event] = $this->makeOrganizerWithEvent();

        $response = $this->actingAs($organizer, 'sanctum')
            ->getJson('/api/v1/events/' . $event->id);

        $creator = $response->json('data.creator');
        $this->assertArrayHasKey('id',   $creator);
        $this->assertArrayHasKey('name', $creator);
        $this->assertArrayNotHasKey('password',       $creator);
        $this->assertArrayNotHasKey('remember_token', $creator);
        $this->assertArrayNotHasKey('email',          $creator);
    }

    public function test_unauthenticated_request_returns_401(): void
    {
        $response = $this->getJson('/api/v1/events');

        $response->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_create_forbidden_for_non_organizer(): void
    {
        [, $community, $category] = $this->makeOrganizerWithEvent();
        $other = User::factory()->create();

        $response = $this->actingAs($other, 'sanctum')
            ->postJson('/api/v1/events', [
                'community_id' => $community->id,
                'category_id'  => $category->id,
                'title'        => 'Unauthorized Event',
                'description'  => 'Should fail.',
                'type'         => 'in_person',
                'visibility'   => 'public',
                'capacity'     => 5,
                'location'     => 'Damascus',
                'starts_at'    => now()->addDays(3)->toDateTimeString(),
                'ends_at'      => now()->addDays(3)->addHours(2)->toDateTimeString(),
            ]);

        $response->assertStatus(403)
            ->assertJsonPath('success', false);
    }

    public function test_validation_error_structure(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/events', []);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Validation failed.')
            ->assertJsonStructure(['errors']);
    }
}
