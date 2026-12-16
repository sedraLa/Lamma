
<?php

namespace Modules\Communities\Contracts;

use App\Models\User;
use Modules\Communities\Models\Community;

interface CommunityServiceInterface
{
    public function create(array $data, User $creator): Community;

    public function update(Community $community, array $data): Community;

    public function delete(Community $community): bool;
}
