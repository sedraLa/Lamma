<?php

namespace Modules\Registrations\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Events\Models\Event;

class Registration extends Model
{
    protected $fillable = [
        'event_id',
        'user_id',
        'status',
        'waitlist_position',
        'check_in_code',
        'checked_in_at',
    ];

    protected function casts(): array
    {
        return [
            'waitlist_position' => 'integer',
            'checked_in_at'     => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
