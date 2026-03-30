<?php

namespace App\Repositories;

use App\Models\Person;
use App\Repositories\Contracts\PersonRepository;
use Illuminate\Support\Collection;

class EloquentPersonRepository implements PersonRepository
{
    public function all(): Collection
    {
        return Person::query()->orderBy('id')->get();
    }

    public function getActive(): Collection
    {
        return Person::query()
            ->where('active', true)
            ->with('meetingRolePrivileges')
            ->orderBy('id')
            ->get();
    }

    public function create(array $attributes): Person
    {
        return Person::query()->create($attributes);
    }

    public function findOrFail(int $id): Person
    {
        return Person::query()->findOrFail($id);
    }

    public function update(Person $person, array $attributes): void
    {
        $person->update($attributes);
    }

    public function delete(Person $person): void
    {
        $person->delete();
    }
}
