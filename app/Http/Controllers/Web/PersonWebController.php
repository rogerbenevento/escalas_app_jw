<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePersonRequest;
use App\Http\Requests\UpdatePersonRequest;
use App\Models\MeetingRole;
use App\Models\Person;
use App\Repositories\Contracts\PersonRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PersonWebController extends Controller
{
    public function __construct(
        private readonly PersonRepository $people,
    ) {}

    public function index(): View
    {
        return view('people.index', [
            'people' => $this->people->all(),
        ]);
    }

    public function create(): View
    {
        return view('people.create', [
            'meetingRoleGroups' => $this->meetingRoleGroupsForForm(),
        ]);
    }

    public function store(StorePersonRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $blockedMeetingRoleIds = $data['blocked_meeting_role_ids'] ?? [];
        unset($data['blocked_meeting_role_ids']);

        if (! array_key_exists('active', $data)) {
            $data['active'] = true;
        }

        $person = $this->people->create($data);
        $person->blockedMeetingRoles()->sync($this->expandBlockedMeetingRoleIds($blockedMeetingRoleIds));

        return redirect()
            ->route('people.index')
            ->with('success', 'Pessoa cadastrada.');
    }

    public function edit(Person $person): View
    {
        $person->load('blockedMeetingRoles');

        return view('people.edit', [
            'person' => $person,
            'meetingRoleGroups' => $this->meetingRoleGroupsForForm(),
        ]);
    }

    public function update(UpdatePersonRequest $request, Person $person): RedirectResponse
    {
        $data = $request->validated();
        $blockedMeetingRoleIds = $data['blocked_meeting_role_ids'] ?? [];
        unset($data['blocked_meeting_role_ids']);

        $this->people->update($person, $data);
        $person->blockedMeetingRoles()->sync($this->expandBlockedMeetingRoleIds($blockedMeetingRoleIds));

        return redirect()
            ->route('people.index')
            ->with('success', 'Pessoa atualizada.');
    }

    /**
     * Uma linha por nome de função (evita checkboxes duplicados quando há registros repetidos em meeting_roles).
     *
     * @return Collection<int, object{name: string, ids: list<int>, checkbox_value: int}>
     */
    private function meetingRoleGroupsForForm(): Collection
    {
        return MeetingRole::query()
            ->orderBy('name')
            ->orderBy('id')
            ->get()
            ->groupBy('name')
            ->map(function ($roles, string $name) {
                $ids = $roles->pluck('id')->map(fn ($id) => (int) $id)->values()->all();

                return (object) [
                    'name' => $name,
                    'ids' => $ids,
                    'checkbox_value' => $ids[0],
                ];
            })
            ->values();
    }

    /**
     * Inclui todos os meeting_roles com o mesmo nome dos ids marcados (duplicatas no banco).
     *
     * @param  list<int|string>  $ids
     * @return list<int>
     */
    private function expandBlockedMeetingRoleIds(array $ids): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if ($ids === []) {
            return [];
        }

        $names = MeetingRole::query()->whereIn('id', $ids)->pluck('name')->unique()->values();

        return MeetingRole::query()
            ->whereIn('name', $names)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    public function destroy(Person $person): RedirectResponse
    {
        $this->people->delete($person);

        return redirect()
            ->route('people.index')
            ->with('success', 'Pessoa removida.');
    }
}
