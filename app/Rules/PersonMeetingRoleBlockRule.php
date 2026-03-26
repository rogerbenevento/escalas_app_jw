<?php

namespace App\Rules;

use App\DTOs\ScaleContext;
use App\Models\Person;
use Illuminate\Support\Collection;

class PersonMeetingRoleBlockRule implements RuleInterface
{
    public function apply(Collection $candidates, ScaleContext $context): Collection
    {
        $roleId = (int) $context->meetingRole->id;

        return $candidates
            ->reject(function (Person $p) use ($roleId) {
                if ($p->relationLoaded('blockedMeetingRoles')) {
                    return $p->blockedMeetingRoles->contains('id', $roleId);
                }

                return $p->blockedMeetingRoles()->where('meeting_roles.id', $roleId)->exists();
            })
            ->values();
    }
}
