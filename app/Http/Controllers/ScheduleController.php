<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\ScheduleRepository;
use Illuminate\Http\JsonResponse;

class ScheduleController extends Controller
{
    public function __construct(
        private readonly ScheduleRepository $schedules,
    ) {}

    public function show(int $week, int $year): JsonResponse
    {
        $items = $this->schedules->getForWeekAndYear($week, $year);

        $scale = [];
        foreach ($items as $row) {
            $roleName = $row->meetingRole->name;
            if (! isset($scale[$roleName])) {
                $scale[$roleName] = [];
            }
            $scale[$roleName][] = $row->person->name;
        }

        return response()->json([
            'week' => $week,
            'year' => $year,
            'scale' => $scale,
        ]);
    }
}
