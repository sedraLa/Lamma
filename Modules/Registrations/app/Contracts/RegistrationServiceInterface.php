<?php

namespace Modules\Registrations\Contracts;

use App\Models\User;
use Modules\Events\Models\Event;
use Modules\Registrations\Models\Registration;

interface RegistrationServiceInterface
{
    public function register(Event $event, User $user): Registration;

    public function cancel(Registration $registration, User $user): void;

    public function checkIn(Event $event, string $checkInCode, User $organizer): Registration;
}
