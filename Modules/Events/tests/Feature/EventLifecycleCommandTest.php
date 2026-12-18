<?php

namespace Modules\Events\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Modules\Communities\Models\Community;
use Modules\Communities\Models\CommunityMembership;
use Modules\Events\Models\Category as EventCategory;
use Modules\Events\Models\Event;
use Modules\Notifications\Notifications\EventReminderNotification;
use Modules\Registrations\Models\Registration;
use Tests\TestCase;

class EventLifecycleCommandTest extends TestCase
{
    use RefreshDatabase;

    private function makeEvent(array $overrides = []): Event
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

        $category = EventCategory::create([
            'name' => 'Tech ' . $suffix,
            'slug' => 'tech-' . $suffix,
        ]);

        return Event::create(array_merge([
            'community_id' => $community->id,
            'category_id'  => $category->id,
            'created_by'   => $organizer->id,
            'title'        => 'Event ' . $suffix,
            'slug'         => 'event-' . $suffix,
            'description'  => 'Test.',
            'type'         => 'in_person',
            'visibility'   => 'public',
            'status'       => 'published',
            'capacity'     => 50,
            'location'     => 'Damascus',
            'starts_at'    => now()->addDays(7),
            'ends_at'      => now()->addDays(7)->addHours(2),
        ], $overrides));
    }

    // ── events:mark-ended ──────────────────────────────────────────────

    public function test_published_event_past_end_is_marked_ended(): void
    {
        $event = $this->makeEvent([
            'status'   => 'published',
            'starts_at' => now()->subHours(3),
            'ends_at'  => now()->subHour(),
        ]);

        $this->artisan('events:mark-ended')->assertExitCode(0);

        $this->assertDatabaseHas('events', [
            'id'     => $event->id,
            'status' => 'ended',
        ]);
    }

    public function test_full_event_past_end_is_marked_ended(): void
    {
        $event = $this->makeEvent([
            'status'   => 'full',
            'starts_at' => now()->subHours(3),
            'ends_at'  => now()->subHour(),
        ]);

        $this->artisan('events:mark-ended')->assertExitCode(0);

        $this->assertDatabaseHas('events', [
            'id'     => $event->id,
            'status' => 'ended',
        ]);
    }

    public function test_cancelled_event_is_not_changed(): void
    {
        $event = $this->makeEvent([
            'status'   => 'cancelled',
            'starts_at' => now()->subHours(3),
            'ends_at'  => now()->subHour(),
        ]);

        $this->artisan('events:mark-ended')->assertExitCode(0);

        $this->assertDatabaseHas('events', [
            'id'     => $event->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_future_event_is_not_changed(): void
    {
        $event = $this->makeEvent([
            'status'   => 'published',
            'starts_at' => now()->addDays(2),
            'ends_at'  => now()->addDays(2)->addHours(2),
        ]);

        $this->artisan('events:mark-ended')->assertExitCode(0);

        $this->assertDatabaseHas('events', [
            'id'     => $event->id,
            'status' => 'published',
        ]);
    }

    // ── registrations:mark-no-shows ────────────────────────────────────

    public function test_confirmed_registration_becomes_no_show_after_event_ends(): void
    {
        $event    = $this->makeEvent([
            'status'    => 'ended',
            'starts_at' => now()->subHours(3),
            'ends_at'   => now()->subHour(),
        ]);
        $attendee = User::factory()->create();

        $registration = Registration::create([
            'event_id'      => $event->id,
            'user_id'       => $attendee->id,
            'status'        => 'confirmed',
            'check_in_code' => 'NOSHOWTST',
        ]);

        $this->artisan('registrations:mark-no-shows')->assertExitCode(0);

        $this->assertDatabaseHas('registrations', [
            'id'     => $registration->id,
            'status' => 'no_show',
        ]);
    }

    public function test_attended_registration_remains_attended(): void
    {
        $event    = $this->makeEvent([
            'status'    => 'ended',
            'starts_at' => now()->subHours(3),
            'ends_at'   => now()->subHour(),
        ]);
        $attendee = User::factory()->create();

        $registration = Registration::create([
            'event_id'      => $event->id,
            'user_id'       => $attendee->id,
            'status'        => 'attended',
            'check_in_code' => 'ATTENDD01',
            'checked_in_at' => now()->subHours(2),
        ]);

        $this->artisan('registrations:mark-no-shows')->assertExitCode(0);

        $this->assertDatabaseHas('registrations', [
            'id'     => $registration->id,
            'status' => 'attended',
        ]);
    }

    public function test_waitlisted_registration_is_not_changed(): void
    {
        $event    = $this->makeEvent([
            'status'    => 'ended',
            'starts_at' => now()->subHours(3),
            'ends_at'   => now()->subHour(),
        ]);
        $attendee = User::factory()->create();

        $registration = Registration::create([
            'event_id' => $event->id,
            'user_id'  => $attendee->id,
            'status'   => 'waitlisted',
            'waitlist_position' => 1,
        ]);

        $this->artisan('registrations:mark-no-shows')->assertExitCode(0);

        $this->assertDatabaseHas('registrations', [
            'id'     => $registration->id,
            'status' => 'waitlisted',
        ]);
    }

    // ── events:send-reminders ──────────────────────────────────────────

    public function test_reminder_sent_to_confirmed_attendee(): void
    {
        Notification::fake();

        $event    = $this->makeEvent([
            'status'    => 'published',
            'starts_at' => now()->addHours(24),
            'ends_at'   => now()->addHours(26),
        ]);
        $attendee = User::factory()->create();

        Registration::create([
            'event_id'      => $event->id,
            'user_id'       => $attendee->id,
            'status'        => 'confirmed',
            'check_in_code' => 'REMINDTST',
        ]);

        $this->artisan('events:send-reminders')->assertExitCode(0);

        Notification::assertSentTo($attendee, EventReminderNotification::class);
    }

    public function test_reminder_not_sent_to_waitlisted_attendee(): void
    {
        Notification::fake();

        $event    = $this->makeEvent([
            'status'    => 'published',
            'starts_at' => now()->addHours(24),
            'ends_at'   => now()->addHours(26),
        ]);
        $attendee = User::factory()->create();

        Registration::create([
            'event_id'         => $event->id,
            'user_id'          => $attendee->id,
            'status'           => 'waitlisted',
            'waitlist_position' => 1,
        ]);

        $this->artisan('events:send-reminders')->assertExitCode(0);

        Notification::assertNotSentTo($attendee, EventReminderNotification::class);
    }

    public function test_reminder_not_sent_to_cancelled_attendee(): void
    {
        Notification::fake();

        $event    = $this->makeEvent([
            'status'    => 'published',
            'starts_at' => now()->addHours(24),
            'ends_at'   => now()->addHours(26),
        ]);
        $attendee = User::factory()->create();

        Registration::create([
            'event_id' => $event->id,
            'user_id'  => $attendee->id,
            'status'   => 'cancelled',
        ]);

        $this->artisan('events:send-reminders')->assertExitCode(0);

        Notification::assertNotSentTo($attendee, EventReminderNotification::class);
    }

    public function test_duplicate_reminder_not_sent(): void
    {
        $event    = $this->makeEvent([
            'status'    => 'published',
            'starts_at' => now()->addHours(24),
            'ends_at'   => now()->addHours(26),
        ]);
        $attendee = User::factory()->create();

        Registration::create([
            'event_id'      => $event->id,
            'user_id'       => $attendee->id,
            'status'        => 'confirmed',
            'check_in_code' => 'DUPCHECK1',
        ]);

        // First run sends the reminder and writes to notifications table.
        $this->artisan('events:send-reminders')->assertExitCode(0);

        $this->assertDatabaseHas('notifications', [
            'notifiable_id'   => $attendee->id,
            'notifiable_type' => \App\Models\User::class,
        ]);

        // Second run should detect the existing row and skip.
        Notification::fake();

        $this->artisan('events:send-reminders')->assertExitCode(0);

        Notification::assertNothingSent();
    }
}
