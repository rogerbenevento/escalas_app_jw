<?php

namespace App\Services;

use App\DTOs\ScaleContext;
use App\Models\Person;
use App\Repositories\Contracts\MeetingRoleRepository;
use App\Repositories\Contracts\PersonRepository;
use App\Repositories\Contracts\ScheduleRepository;
use App\Rules\RuleInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ScaleGeneratorService
{
    /**
     * @param  list<RuleInterface>  $rules
     */
    public function __construct(
        private readonly MeetingRoleRepository $meetingRoles,
        private readonly PersonRepository $people,
        private readonly ScheduleRepository $schedules,
        private readonly array $rules,
    ) {}

    /**
     * @return array{week: int, year: int, scale: array<string, list<string>>}
     */
    public function generate(int $week, int $year): array
    {
        $roles = $this->meetingRoles->allWithSlotsAndAllowedRoles();

        $activePeople = $this->people->getActive();

        /** @var Collection<int, int> $assigned */
        $assigned = collect();

        $scale = [];
        $rows = [];

        foreach ($roles as $role) {
            $scale[$role->name] = [];
            /** @var Collection<int, int> $assignedInRole */
            $assignedInRole = collect();

            foreach ($role->slots as $slot) {
                $candidates = $activePeople
                    ->reject(fn (Person $p) => $assigned->contains((int) $p->id))
                    ->values();

                $context = new ScaleContext($week, $year, $role, $slot, $assignedInRole);

                foreach ($this->rules as $rule) {
                    $candidates = $rule->apply($candidates, $context);
                }

                $required = (int) $slot->quantity;
                if ($candidates->count() < $required) {
                    throw new \RuntimeException(
                        "Não há pessoas suficientes para '{$role->name} > {$slot->name}'. ".
                        "Necessário: {$required}, disponível: {$candidates->count()}. ".
                        'Verifique cargos permitidos, bloqueios e regra de repetição recente.'
                    );
                }

                $picked = $candidates->shuffle()->values()->take($required);

                foreach ($picked as $person) {
                    $assigned->push((int) $person->id);
                    $assignedInRole->push((int) $person->id);
                    $scale[$role->name][] = $person->name;

                    $rows[] = [
                        'week' => $week,
                        'year' => $year,
                        'meeting_role_id' => $role->id,
                        'meeting_role_slot_id' => $slot->id,
                        'person_id' => $person->id,
                        'created_at' => now()->format('Y-m-d H:i:s'),
                    ];
                }
            }
        }

        DB::transaction(function () use ($week, $year, $rows) {
            $this->schedules->deleteForWeekAndYear($week, $year);
            $this->schedules->insertMany($rows);
        });

        return [
            'week' => $week,
            'year' => $year,
            'scale' => $scale,
        ];
    }
}
