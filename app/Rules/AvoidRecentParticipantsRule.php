<?php

namespace App\Rules;

use App\DTOs\ScaleContext;
use App\Models\Person;
use App\Repositories\Contracts\ScheduleRepository;
use Illuminate\Support\Collection;

class AvoidRecentParticipantsRule implements RuleInterface
{
    private const DEFAULT_LOOKBACK_WEEKS = 4;

    public function __construct(
        private readonly ScheduleRepository $schedules,
    ) {}

    public function apply(Collection $candidates, ScaleContext $context): Collection
    {
        if ($candidates->isEmpty()) {
            return $candidates;
        }

        $recentPersonIds = $this->schedules->getPersonIdsForMeetingRoleInRecentWeeks(
            $context->meetingRole->id,
            $context->week,
            $context->year,
            self::DEFAULT_LOOKBACK_WEEKS
        );

        if ($recentPersonIds === []) {
            return $candidates;
        }

        return $candidates
            ->reject(fn (Person $p) => in_array((int) $p->id, $recentPersonIds, true))
            ->values();
    }
}
