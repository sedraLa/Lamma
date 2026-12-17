<?php

namespace Modules\Communities\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Communities\Contracts\CommunityServiceInterface;
use Modules\Communities\Models\Community;

class CommunityService implements CommunityServiceInterface
{
    public function create(array $data, User $creator): Community
    {
        return DB::transaction(function () use ($data, $creator) {
            $community = Community::create([
                'name'        => $data['name'],
                'slug'        => Str::slug($data['name']) . '-' . Str::lower(Str::random(6)),
                'description' => $data['description'] ?? null,
                'city'        => $data['city'],
                'created_by'  => $creator->id,
            ]);

            $community->memberships()->create([
                'user_id'   => $creator->id,
                'role'      => 'organizer',
                'status'    => 'active',
                'joined_at' => now(),
            ]);

            return $community;
        });
    }

    public function update(Community $community, array $data): Community
    {
        $community->update([
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'city'        => $data['city'],
        ]);

        return $community;
    }

    public function delete(Community $community): bool
    {
        return $community->delete();
    }
}
