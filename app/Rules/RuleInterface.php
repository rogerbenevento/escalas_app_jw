<?php

namespace App\Rules;

use App\DTOs\ScaleContext;
use App\Models\Person;
use Illuminate\Support\Collection;

interface RuleInterface
{
    /**
     * @param  Collection<int, Person>  $candidates
     * @return Collection<int, Person>
     */
    public function apply(Collection $candidates, ScaleContext $context): Collection;
}
