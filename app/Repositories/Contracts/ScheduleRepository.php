<?php

namespace App\Repositories\Contracts;

use App\Models\Person;
use App\Models\Schedule;
use Illuminate\Support\Collection;

interface ScheduleRepository
{
    public function deleteForWeekAndYear(int $week, int $year): void;

    /**
     * @param  array<int, array<string, mixed>>  $rows
     */
    public function insertMany(array $rows): void;

    /**
     * @return Collection<int, Schedule>
     */
    public function getForWeekAndYear(int $week, int $year): Collection;

    /**
     * @param  Collection<int, Person>  $candidates
     * @return array<int, int> person_id => assignment_count for the slot
     */
    public function countAssignmentsPerPersonForSlot(int $meetingRoleSlotId, Collection $candidates): array;

    /**
     * Person IDs assigned to this meeting role in the lookback window (exclusive of the anchor week).
     *
     * @return array<int, int>
     */
    public function getPersonIdsForMeetingRoleInRecentWeeks(
        int $meetingRoleId,
        int $anchorWeek,
        int $anchorYear,
        int $lookbackWeeks
    ): array;
}
