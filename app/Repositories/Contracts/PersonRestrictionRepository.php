<?php

namespace App\Repositories\Contracts;

interface PersonRestrictionRepository
{
    /**
     * IDs of people who cannot be assigned together with any of the given IDs.
     *
     * @param  iterable<int>  $assignedPersonIds
     * @return array<int, int>
     */
    public function getPersonIdsIncompatibleWith(iterable $assignedPersonIds): array;
}
