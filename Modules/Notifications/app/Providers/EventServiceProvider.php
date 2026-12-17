<?php

namespace Modules\Notifications\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\Events\Events\EventCancelled;
use Modules\Notifications\Listeners\SendEventCancelledNotifications;
use Modules\Notifications\Listeners\SendRegistrationConfirmedNotification;
use Modules\Notifications\Listeners\SendRegistrationPromotedNotification;
use Modules\Registrations\Events\RegistrationConfirmed;
use Modules\Registrations\Events\RegistrationPromoted;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        RegistrationConfirmed::class => [
            SendRegistrationConfirmedNotification::class,
        ],
        RegistrationPromoted::class => [
            SendRegistrationPromotedNotification::class,
        ],
        EventCancelled::class => [
            SendEventCancelledNotifications::class,
        ],
    ];

    protected static $shouldDiscoverEvents = false;
}
