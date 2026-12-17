<?php

namespace Modules\Events\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Communities\Models\Community;
use Modules\Registrations\Models\Registration;
use App\Models\User;

class Event extends Model
{
    protected $fillable = [
        'community_id',
        'category_id',
        'created_by',
        'title',
        'slug',
        'description',
        'type',
        'visibility',
        'status',
        'capacity',
        'location',
        'meeting_url',
        'starts_at',
        'ends_at',
        'cover_image',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at'   => 'datetime',
            'capacity'  => 'integer',
        ];
    }

    public function community(): BelongsTo
    {
        return $this->belongsTo(Community::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
