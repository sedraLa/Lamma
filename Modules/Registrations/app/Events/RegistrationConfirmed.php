<?php

namespace Modules\Registrations\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Registrations\Models\Registration;

class RegistrationConfirmed
{
    use Dispatchable, SerializesModels;

    public function __construct(public readonly Registration $registration) {}
}
