<?php

namespace App\Rules;

use App\DTOs\ScaleContext;
use App\Models\Person;
use App\Repositories\Contracts\PersonRestrictionRepository;
use Illuminate\Support\Collection;

class RestrictionRule implements RuleInterface
{
    public function __construct(
        private readonly PersonRestrictionRepository $personRestrictions,
    ) {}

    public function apply(Collection $candidates, ScaleContext $context): Collection
    {
        $blocked = $this->personRestrictions->getPersonIdsIncompatibleWith($context->assignedPersonIds);

        if ($blocked === []) {
            return $candidates;
        }

        return $candidates
            ->reject(fn (Person $p) => in_array((int) $p->id, $blocked, true))
            ->values();
    }
}
