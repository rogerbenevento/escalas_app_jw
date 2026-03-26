<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMeetingRoleRequest;
use App\Models\MeetingRole;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class MeetingRoleController extends Controller
{
    public function index(): JsonResponse
    {
        $roles = MeetingRole::query()
            ->with(['slots' => fn ($q) => $q->orderBy('id'), 'slots.allowedRoles'])
            ->orderBy('id')
            ->get();

        return response()->json($roles);
    }

    public function store(StoreMeetingRoleRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $role = DB::transaction(function () use ($validated) {
            $role = MeetingRole::query()->create([
                'name' => $validated['name'],
            ]);

            foreach ($validated['slots'] ?? [] as $slotData) {
                $slot = $role->slots()->create([
                    'name' => $slotData['name'],
                    'quantity' => $slotData['quantity'],
                ]);

                foreach ($slotData['allowed_roles'] as $roleName) {
                    $slot->allowedRoles()->create([
                        'role' => $roleName,
                    ]);
                }
            }

            return $role;
        });

        $role->load(['slots' => fn ($q) => $q->orderBy('id'), 'slots.allowedRoles']);

        return response()->json($role, 201);
    }
}
