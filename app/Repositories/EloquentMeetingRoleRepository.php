<?php

namespace App\Repositories;

use App\Models\MeetingRole;
use App\Repositories\Contracts\MeetingRoleRepository;
use Illuminate\Support\Collection;

class EloquentMeetingRoleRepository implements MeetingRoleRepository
{
    public function allWithSlotsAndAllowedRoles(): Collection
    {
        return MeetingRole::query()
            ->with(['slots' => fn ($q) => $q->orderBy('id'), 'slots.allowedRoles'])
            ->orderBy('id')
            ->get();
    }
}
