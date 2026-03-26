<?php

namespace App\DTOs;

use App\Models\MeetingRole;
use App\Models\MeetingRoleSlot;
use Illuminate\Support\Collection;

readonly class ScaleContext
{
    /**
     * @param  Collection<int, int>  $assignedPersonIds
     */
    public function __construct(
        public int $week,
        public int $year,
        public MeetingRole $meetingRole,
        public MeetingRoleSlot $meetingRoleSlot,
        public Collection $assignedPersonIds,
    ) {}
}
