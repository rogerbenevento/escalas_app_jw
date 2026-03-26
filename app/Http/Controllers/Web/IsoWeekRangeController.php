<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Support\IsoWeekDateRange;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IsoWeekRangeController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'week' => ['required', 'integer', 'min:1', 'max:53'],
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
        ]);

        $year = (int) $data['year'];
        $week = (int) $data['week'];

        [$start, $end] = IsoWeekDateRange::bounds($year, $week);

        return response()->json([
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
            'label' => IsoWeekDateRange::label($year, $week),
        ]);
    }
}
