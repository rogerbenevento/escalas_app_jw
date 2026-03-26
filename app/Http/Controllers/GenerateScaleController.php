<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenerateScaleRequest;
use App\Services\ScaleGeneratorService;
use Illuminate\Http\JsonResponse;

class GenerateScaleController extends Controller
{
    public function __construct(
        private readonly ScaleGeneratorService $scaleGenerator,
    ) {}

    public function store(GenerateScaleRequest $request): JsonResponse
    {
        $data = $request->validated();

        $payload = $this->scaleGenerator->generate(
            (int) $data['week'],
            (int) $data['year'],
        );

        return response()->json($payload);
    }
}
