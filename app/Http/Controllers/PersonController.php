<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePersonRequest;
use App\Repositories\Contracts\PersonRepository;
use Illuminate\Http\JsonResponse;

class PersonController extends Controller
{
    public function __construct(
        private readonly PersonRepository $people,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json($this->people->all());
    }

    public function store(StorePersonRequest $request): JsonResponse
    {
        $data = $request->validated();
        $blockedMeetingRoleIds = $data['blocked_meeting_role_ids'] ?? [];
        unset($data['blocked_meeting_role_ids']);

        if (! array_key_exists('active', $data)) {
            $data['active'] = true;
        }

        $person = $this->people->create($data);
        $person->blockedMeetingRoles()->sync($blockedMeetingRoleIds);

        return response()->json($person->load('blockedMeetingRoles'), 201);
    }
}
