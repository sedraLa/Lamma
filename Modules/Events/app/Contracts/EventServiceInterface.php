<?php

namespace Modules\Events\Contracts;

use App\Models\User;
use Modules\Events\Models\Event;

interface EventServiceInterface
{
    public function create(array $data, User $creator): Event;

    public function update(Event $event, array $data): Event;

    public function cancel(Event $event): void;

    public function delete(Event $event): bool;
}
