<?php

namespace App\Repositories;

use App\Models\Schedule;
use App\Repositories\Contracts\ScheduleRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EloquentScheduleRepository implements ScheduleRepository
{
    public function deleteForWeekAndYear(int $week, int $year): void
    {
        Schedule::query()
            ->where('week', $week)
            ->where('year', $year)
            ->delete();
    }

    public function insertMany(array $rows): void
    {
        if ($rows === []) {
            return;
        }

        DB::table('schedules')->insert($rows);
    }

    public function getForWeekAndYear(int $week, int $year): Collection
    {
        return Schedule::query()
            ->where('week', $week)
            ->where('year', $year)
            ->with(['meetingRole', 'meetingRoleSlot', 'person'])
            ->orderBy('meeting_role_id')
            ->orderBy('meeting_role_slot_id')
            ->orderBy('id')
            ->get();
    }

    public function countAssignmentsPerPersonForSlot(int $meetingRoleSlotId, Collection $candidates): array
    {
        $ids = $candidates->pluck('id')->all();
        if ($ids === []) {
            return [];
        }

        $counts = Schedule::query()
            ->where('meeting_role_slot_id', $meetingRoleSlotId)
            ->whereIn('person_id', $ids)
            ->selectRaw('person_id, COUNT(*) as cnt')
            ->groupBy('person_id')
            ->pluck('cnt', 'person_id');

        $out = [];
        foreach ($ids as $id) {
            $out[(int) $id] = (int) ($counts[$id] ?? 0);
        }

        return $out;
    }

    public function getPersonIdsForMeetingRoleInRecentWeeks(
        int $meetingRoleId,
        int $anchorWeek,
        int $anchorYear,
        int $lookbackWeeks
    ): array {
        if ($lookbackWeeks < 1) {
            return [];
        }

        $anchor = Carbon::now()->setISODate($anchorYear, $anchorWeek)->startOfWeek();
        $pairs = [];

        for ($i = 1; $i <= $lookbackWeeks; $i++) {
            $d = $anchor->copy()->subWeeks($i);
            $pairs[] = [(int) $d->isoWeekYear(), (int) $d->isoWeek()];
        }

        $query = Schedule::query()->where('meeting_role_id', $meetingRoleId);

        $query->where(function ($q) use ($pairs) {
            foreach ($pairs as [$y, $w]) {
                $q->orWhere(function ($inner) use ($y, $w) {
                    $inner->where('year', $y)->where('week', $w);
                });
            }
        });

        return $query->distinct()->pluck('person_id')->all();
    }
}
