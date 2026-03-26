<?php

namespace App\Repositories\Contracts;

use App\Models\Person;
use Illuminate\Support\Collection;

interface PersonRepository
{
    /**
     * @return Collection<int, Person>
     */
    public function all(): Collection;

    /**
     * @return Collection<int, Person>
     */
    public function getActive(): Collection;

    /**
     * @param  array{name: string, role: string, active?: bool}  $attributes
     */
    public function create(array $attributes): Person;

    public function findOrFail(int $id): Person;

    /**
     * @param  array{name?: string, role?: string, active?: bool}  $attributes
     */
    public function update(Person $person, array $attributes): void;

    public function delete(Person $person): void;
}
