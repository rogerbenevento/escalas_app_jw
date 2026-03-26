<?php

namespace App\Rules;

use App\DTOs\ScaleContext;
use App\Models\Person;
use App\Repositories\Contracts\ScheduleRepository;
use Illuminate\Support\Collection;

class RotationRule implements RuleInterface
{
    public function __construct(
        private readonly ScheduleRepository $schedules,
    ) {}

    public function apply(Collection $candidates, ScaleContext $context): Collection
    {
        if ($candidates->isEmpty()) {
            return $candidates;
        }

        $counts = $this->schedules->countAssignmentsPerPersonForSlot(
            $context->meetingRoleSlot->id,
            $candidates
        );

        $need = max(1, (int) $context->meetingRoleSlot->quantity);

        $grouped = $candidates->groupBy(fn (Person $p) => $counts[(int) $p->id] ?? 0);

        $sortedKeys = $grouped->keys()->sort()->values();

        $pool = collect();
        foreach ($sortedKeys as $key) {
            /** @var Collection<int, Person> $group */
            $group = $grouped->get($key, collect());
            $pool = $pool->merge($group);
            if ($pool->count() >= $need) {
                return $pool->values();
            }
        }

        return $candidates->values();
    }
}
