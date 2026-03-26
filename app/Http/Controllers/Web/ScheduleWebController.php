<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ScheduleRepository;
use App\Support\IsoWeekDateRange;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleWebController extends Controller
{
    public function __construct(
        private readonly ScheduleRepository $schedules,
    ) {}

    public function index(): View
    {
        $now = now();
        $week = (int) old('week', $now->isoWeek());
        $year = (int) old('year', $now->isoWeekYear());

        return view('schedule.index', [
            'week' => $week,
            'year' => $year,
            'weekRangeLabel' => IsoWeekDateRange::label($year, $week),
        ]);
    }

    public function lookup(Request $request): RedirectResponse
    {
        $request->validate([
            'week' => ['required', 'integer', 'min:1', 'max:53'],
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
        ]);

        return redirect()->route('schedule.show', [
            'week' => $request->integer('week'),
            'year' => $request->integer('year'),
        ]);
    }

    public function show(int $week, int $year): View
    {
        $items = $this->schedules->getForWeekAndYear($week, $year);

        $scale = [];
        foreach ($items as $row) {
            $roleName = $row->meetingRole->name;
            $slotName = $row->meetingRoleSlot->name;
            if (! isset($scale[$roleName])) {
                $scale[$roleName] = [];
            }
            if (! isset($scale[$roleName][$slotName])) {
                $scale[$roleName][$slotName] = [];
            }
            $scale[$roleName][$slotName][] = $row->person->name;
        }

        return view('schedule.show', [
            'week' => $week,
            'year' => $year,
            'weekRangeLabel' => IsoWeekDateRange::label($year, $week),
            'scale' => $scale,
            'empty' => $items->isEmpty(),
        ]);
    }
}
