<?php

namespace Modules\Registrations\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Communities\Models\Community;
use Modules\Communities\Models\CommunityMembership;
use Modules\Events\Models\Category;
use Modules\Events\Models\Event;
use Modules\Registrations\Models\Registration;
use Tests\TestCase;

class RegistrationApiTest extends TestCase
{
    use RefreshDatabase;

    private function makePublishedEvent(int $capacity = 10): array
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
        return [$organizer, $event];
    }

    public function test_register_returns_confirmed_registration(): void
    {
        [, $event] = $this->makePublishedEvent();
        $attendee  = User::factory()->create();

        $response = $this->actingAs($attendee, 'sanctum')
            ->postJson('/api/v1/registrations', ['event_id' => $event->id]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'confirmed')
            ->assertJsonStructure(['data' => ['id', 'event_id', 'status', 'check_in_code']]);

        $this->assertDatabaseHas('registrations', [
            'event_id' => $event->id,
            'user_id'  => $attendee->id,
            'status'   => 'confirmed',
        ]);
    }

    public function test_register_returns_waitlisted_when_full(): void
    {
        [, $event] = $this->makePublishedEvent(capacity: 1);
        $first     = User::factory()->create();
        $second    = User::factory()->create();

        $this->actingAs($first, 'sanctum')
            ->postJson('/api/v1/registrations', ['event_id' => $event->id])
            ->assertCreated();

        $response = $this->actingAs($second, 'sanctum')
            ->postJson('/api/v1/registrations', ['event_id' => $event->id]);

        $response->assertCreated()
            ->assertJsonPath('data.status', 'waitlisted');

        $data = $response->json('data');
        $this->assertNull($data['check_in_code']);
    }

    public function test_cancel_registration(): void
    {
        [, $event] = $this->makePublishedEvent();
        $attendee  = User::factory()->create();

        $registration = Registration::create([
            'event_id'      => $event->id,
            'user_id'       => $attendee->id,
            'status'        => 'confirmed',
            'check_in_code' => 'TESTCODE',
        ]);

        $response = $this->actingAs($attendee, 'sanctum')
            ->deleteJson('/api/v1/registrations/' . $registration->id);

        $response->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('registrations', [
            'id'     => $registration->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_cancel_forbidden_for_non_owner(): void
    {
        [, $event] = $this->makePublishedEvent();
        $owner     = User::factory()->create();
        $other     = User::factory()->create();

        $registration = Registration::create([
            'event_id'      => $event->id,
            'user_id'       => $owner->id,
            'status'        => 'confirmed',
            'check_in_code' => 'TESTXYZ1',
        ]);

        $response = $this->actingAs($other, 'sanctum')
            ->deleteJson('/api/v1/registrations/' . $registration->id);

        $response->assertStatus(403)
            ->assertJsonPath('success', false);
    }

    public function test_status_returns_registration(): void
    {
        [, $event] = $this->makePublishedEvent();
        $attendee  = User::factory()->create();

        Registration::create([
            'event_id'      => $event->id,
            'user_id'       => $attendee->id,
            'status'        => 'confirmed',
            'check_in_code' => 'STATTEST',
        ]);

        $response = $this->actingAs($attendee, 'sanctum')
            ->getJson('/api/v1/events/' . $event->id . '/registration-status');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'confirmed');
    }

    public function test_status_returns_null_when_not_registered(): void
    {
        [, $event] = $this->makePublishedEvent();
        $user      = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/events/' . $event->id . '/registration-status');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data', null);
    }

    public function test_register_validation_missing_event_id(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/registrations', []);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['event_id']]);
    }

    public function test_unauthenticated_register_returns_401(): void
    {
        $response = $this->postJson('/api/v1/registrations', ['event_id' => 1]);

        $response->assertStatus(401)
            ->assertJsonPath('success', false);
    }
}
