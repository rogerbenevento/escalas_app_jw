<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\MeetingRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class MeetingRoleWebController extends Controller
{
    public function index(): View
    {
        $roles = MeetingRole::query()
            ->with(['slots' => fn ($q) => $q->orderBy('id'), 'slots.allowedRoles'])
            ->orderBy('id')
            ->get();

        return view('meeting_roles.index', ['roles' => $roles]);
    }

    public function create(): View
    {
        return view('meeting_roles.create');
    }

    public function edit(MeetingRole $meeting_role): View
    {
        $meeting_role->load(['slots' => fn ($q) => $q->orderBy('id'), 'slots.allowedRoles']);

        return view('meeting_roles.edit', [
            'role' => $meeting_role,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedPayload($request);

        DB::transaction(function () use ($validated) {
            $role = MeetingRole::query()->create([
                'name' => $validated['name'],
            ]);

            foreach ($validated['slots'] as $slotData) {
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
        });

        return redirect()
            ->route('meeting-roles.index')
            ->with('success', 'Função da reunião cadastrada.');
    }

    public function update(Request $request, MeetingRole $meeting_role): RedirectResponse
    {
        $validated = $this->validatedPayload($request);

        DB::transaction(function () use ($meeting_role, $validated) {
            $meeting_role->update([
                'name' => $validated['name'],
            ]);

            $meeting_role->slots()->delete();

            foreach ($validated['slots'] as $slotData) {
                $slot = $meeting_role->slots()->create([
                    'name' => $slotData['name'],
                    'quantity' => $slotData['quantity'],
                ]);

                foreach ($slotData['allowed_roles'] as $roleName) {
                    $slot->allowedRoles()->create([
                        'role' => $roleName,
                    ]);
                }
            }
        });

        return redirect()
            ->route('meeting-roles.index')
            ->with('success', 'Função da reunião atualizada.');
    }

    public function destroy(MeetingRole $meeting_role): RedirectResponse
    {
        $meeting_role->delete();

        return redirect()
            ->route('meeting-roles.index')
            ->with('success', 'Função removida.');
    }

    /**
     * @return array{name: string, slots: array<int, array{name: string, quantity: int, allowed_roles: array<int, string>}>}
     */
    private function validatedPayload(Request $request): array
    {
        $slots = collect($request->input('slots', []))
            ->filter(fn ($s) => is_array($s) && ! empty($s['name']))
            ->map(function (array $s) {
                $roles = $s['allowed_roles'] ?? [];
                if (! is_array($roles)) {
                    $roles = [];
                }

                return [
                    'name' => $s['name'],
                    'quantity' => (int) ($s['quantity'] ?? 1),
                    'allowed_roles' => array_values(array_filter($roles, fn ($r) => is_string($r) && $r !== '')),
                ];
            })
            ->values()
            ->all();

        $validator = Validator::make(
            [
                'name' => $request->input('name'),
                'slots' => $slots,
            ],
            [
                'name' => ['required', 'string', 'max:255'],
                'slots' => ['required', 'array', 'min:1'],
                'slots.*.name' => ['required', 'string', 'max:255'],
                'slots.*.quantity' => ['required', 'integer', 'min:1', 'max:255'],
                'slots.*.allowed_roles' => ['required', 'array', 'min:1'],
                'slots.*.allowed_roles.*' => ['string', 'max:64'],
            ]
        );

        /** @var array{name: string, slots: array<int, array{name: string, quantity: int, allowed_roles: array<int, string>}>} $validated */
        $validated = $validator->validate();

        return $validated;
    }
}
