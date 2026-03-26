<?php

namespace App\Repositories;

use App\Models\PersonRestriction;
use App\Repositories\Contracts\PersonRestrictionRepository;
use Illuminate\Support\Collection;

class EloquentPersonRestrictionRepository implements PersonRestrictionRepository
{
    public function getPersonIdsIncompatibleWith(iterable $assignedPersonIds): array
    {
        $ids = Collection::make($assignedPersonIds)->unique()->filter()->values()->all();
        if ($ids === []) {
            return [];
        }

        return PersonRestriction::query()
            ->where(function ($q) use ($ids) {
                $q->whereIn('person_a_id', $ids)
                    ->orWhereIn('person_b_id', $ids);
            })
            ->get()
            ->flatMap(function (PersonRestriction $r) use ($ids) {
                $blocked = [];
                if (in_array((int) $r->person_a_id, $ids, true)) {
                    $blocked[] = (int) $r->person_b_id;
                }
                if (in_array((int) $r->person_b_id, $ids, true)) {
                    $blocked[] = (int) $r->person_a_id;
                }

                return $blocked;
            })
            ->unique()
            ->values()
            ->all();
    }
}
