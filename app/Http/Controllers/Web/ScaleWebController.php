<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\GenerateScaleRequest;
use App\Services\ScaleGeneratorService;
use App\Support\IsoWeekDateRange;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ScaleWebController extends Controller
{
    public function __construct(
        private readonly ScaleGeneratorService $scaleGenerator,
    ) {}

    public function create(): View
    {
        $now = now();
        $week = (int) old('week', $now->isoWeek());
        $year = (int) old('year', $now->isoWeekYear());

        return view('scale.generate', [
            'week' => $week,
            'year' => $year,
            'weekRangeLabel' => IsoWeekDateRange::label($year, $week),
        ]);
    }

    public function store(GenerateScaleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        try {
            $this->scaleGenerator->generate(
                (int) $data['week'],
                (int) $data['year'],
            );
        } catch (\RuntimeException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['generation' => $e->getMessage()]);
        }

        return redirect()
            ->route('schedule.show', [
                'week' => $data['week'],
                'year' => $data['year'],
            ])
            ->with('success', 'Escala gerada e salva.');
    }
}
