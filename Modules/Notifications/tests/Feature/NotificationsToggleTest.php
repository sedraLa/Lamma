<?php

namespace Modules\Notifications\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Event;
use Modules\Events\Models\Category;
use Modules\Events\Models\Event as EventModel;
use Modules\Registrations\Events\RegistrationConfirmed;
use Modules\Registrations\Models\Registration;
use Modules\Communities\Models\Community;
use Modules\Communities\Models\CommunityMembership;
use App\Models\User;
use Tests\TestCase;

class NotificationsToggleTest extends TestCase
{
    use RefreshDatabase;

    private function makePublishedEvent(User $organizer, int $capacity = 10): EventModel
    {
        $suffix = uniqid();

        $community = Community::create([
            'name'       => 'Test Community ' . $suffix,
            'slug'       => 'test-community-' . $suffix,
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

        $category = Category::create([
            'name' => 'Tech ' . $suffix,
            'slug' => 'tech-' . $suffix,
        ]);

        return EventModel::create([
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
    }

    public function test_registration_works_and_notification_is_stored_when_enabled(): void
    {
        Config::set('notifications.enabled', true);

        $organizer = User::factory()->create();
        $attendee  = User::factory()->create();
        $event     = $this->makePublishedEvent($organizer);

        $service      = app(\Modules\Registrations\Contracts\RegistrationServiceInterface::class);
        $registration = $service->register($event, $attendee);

        $this->assertSame('confirmed', $registration->status);
        $this->assertNotNull($registration->check_in_code);

        $this->assertDatabaseHas('registrations', [
            'event_id' => $event->id,
            'user_id'  => $attendee->id,
            'status'   => 'confirmed',
        ]);

        $this->assertDatabaseHas('notifications', [
            'notifiable_type' => User::class,
            'notifiable_id'   => $attendee->id,
        ]);

        $notification = $attendee->notifications()->first();
        $this->assertNotNull($notification);

        $data = is_array($notification->data)
            ? $notification->data
            : json_decode($notification->data, true);

        $this->assertSame('registration_confirmed', $data['type']);
        $this->assertSame($event->id, $data['event_id']);
    }

    public function test_registration_works_but_no_notification_stored_when_disabled(): void
    {
        Config::set('notifications.enabled', false);

        $organizer = User::factory()->create();
        $attendee  = User::factory()->create();
        $event     = $this->makePublishedEvent($organizer);

        $service      = app(\Modules\Registrations\Contracts\RegistrationServiceInterface::class);
        $registration = $service->register($event, $attendee);

        $this->assertSame('confirmed', $registration->status);

        $this->assertDatabaseHas('registrations', [
            'event_id' => $event->id,
            'user_id'  => $attendee->id,
            'status'   => 'confirmed',
        ]);

        $this->assertDatabaseMissing('notifications', [
            'notifiable_id' => $attendee->id,
        ]);
    }

    public function test_dispatched_event_is_captured_when_disabled(): void
    {
        Config::set('notifications.enabled', false);

        Event::fake([RegistrationConfirmed::class]);

        $organizer = User::factory()->create();
        $attendee  = User::factory()->create();
        $event     = $this->makePublishedEvent($organizer);

        $service = app(\Modules\Registrations\Contracts\RegistrationServiceInterface::class);
        $service->register($event, $attendee);

        Event::assertDispatched(RegistrationConfirmed::class);

        $attendee->refresh();
        $this->assertCount(0, $attendee->notifications);
    }

    public function test_waitlist_promotion_stores_notification(): void
    {
        Config::set('notifications.enabled', true);

        $organizer = User::factory()->create();
        $attendee1 = User::factory()->create();
        $attendee2 = User::factory()->create();
        $event     = $this->makePublishedEvent($organizer, capacity: 1);

        $service = app(\Modules\Registrations\Contracts\RegistrationServiceInterface::class);

        $reg1 = $service->register($event, $attendee1);
        $this->assertSame('confirmed', $reg1->status);

        $reg2 = $service->register($event, $attendee2);
        $this->assertSame('waitlisted', $reg2->status);

        $service->cancel($reg1, $attendee1);

        $reg2->refresh();
        $this->assertSame('confirmed', $reg2->status);

        $this->assertDatabaseHas('notifications', [
            'notifiable_type' => User::class,
            'notifiable_id'   => $attendee2->id,
        ]);

        $promoted = $attendee2->notifications()->get()->first(function ($n) {
            $data = is_array($n->data) ? $n->data : json_decode($n->data, true);
            return ($data['type'] ?? '') === 'registration_promoted';
        });

        $this->assertNotNull($promoted);
    }
}
