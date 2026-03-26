<?php

namespace App\Repositories\Contracts;

use App\Models\MeetingRole;
use Illuminate\Support\Collection;

interface MeetingRoleRepository
{
    /**
     * @return Collection<int, MeetingRole>
     */
    public function allWithSlotsAndAllowedRoles(): Collection;
}
