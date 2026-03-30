<?php

namespace App\Rules;

use App\DTOs\ScaleContext;
use App\Models\Person;
use Illuminate\Support\Collection;

class EligibilityRule implements RuleInterface
{
    public function apply(Collection $candidates, ScaleContext $context): Collection
    {
        $meetingRoleId = (int) $context->meetingRole->id;

        return $candidates
            ->filter(function (Person $p) use ($meetingRoleId) {
                if ($p->relationLoaded('meetingRolePrivileges')) {
                    return $p->meetingRolePrivileges->contains('id', $meetingRoleId);
                }

                return $p->meetingRolePrivileges()->where('meeting_roles.id', $meetingRoleId)->exists();
            })
            ->values();
    }
}
