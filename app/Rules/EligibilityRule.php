<?php

namespace App\Rules;

use App\DTOs\ScaleContext;
use App\Models\Person;
use Illuminate\Support\Collection;

class EligibilityRule implements RuleInterface
{
    public function apply(Collection $candidates, ScaleContext $context): Collection
    {
        $slot = $context->meetingRoleSlot;
        $allowed = $slot->relationLoaded('allowedRoles')
            ? $slot->allowedRoles->pluck('role')
            : $slot->allowedRoles()->pluck('role');

        if ($allowed->isEmpty()) {
            return collect();
        }

        return $candidates
            ->filter(fn (Person $p) => $allowed->contains($p->role))
            ->values();
    }
}
