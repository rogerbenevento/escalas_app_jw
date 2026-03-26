<?php

namespace Database\Seeders;

use App\Models\MeetingRole;
use App\Models\Person;
use App\Models\PersonRestriction;
use Illuminate\Database\Seeder;

class ScaleDemoSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->people() as $row) {
            Person::query()->create([
                'name' => $row['name'],
                'role' => $row['role'],
                'active' => true,
            ]);
        }

        $this->seedMeetingRoles();

        $joao = Person::query()->where('name', 'João')->value('id');
        $carlos = Person::query()->where('name', 'Carlos')->value('id');

        if ($joao && $carlos) {
            PersonRestriction::query()->create([
                'person_a_id' => min((int) $joao, (int) $carlos),
                'person_b_id' => max((int) $joao, (int) $carlos),
            ]);
        }
    }

    /**
     * @return list<array{name: string, role: string}>
     */
    private function people(): array
    {
        return [
            ['name' => 'João', 'role' => 'anciao'],
            ['name' => 'Carlos', 'role' => 'servo'],
            ['name' => 'Mateus', 'role' => 'servo'],
            ['name' => 'Pedro', 'role' => 'servo'],
            ['name' => 'Lucas', 'role' => 'publicador'],
            ['name' => 'Tiago', 'role' => 'publicador'],
            ['name' => 'Rafael', 'role' => 'servo'],
            ['name' => 'Bruno', 'role' => 'publicador'],
            ['name' => 'André', 'role' => 'anciao'],
            ['name' => 'Marcos', 'role' => 'servo'],
            ['name' => 'Paulo', 'role' => 'publicador'],
        ];
    }

    private function seedMeetingRoles(): void
    {
        $leitura = MeetingRole::query()->create(['name' => 'Leitura da Sentinela']);
        $slot = $leitura->slots()->create(['name' => 'leitor', 'quantity' => 1]);
        foreach (['anciao', 'servo'] as $role) {
            $slot->allowedRoles()->create(['role' => $role]);
        }

        $microfone = MeetingRole::query()->create(['name' => 'Microfone Volante']);
        $slot = $microfone->slots()->create(['name' => 'microfone', 'quantity' => 2]);
        foreach (['anciao', 'servo', 'publicador'] as $role) {
            $slot->allowedRoles()->create(['role' => $role]);
        }

        $indicadores = MeetingRole::query()->create(['name' => 'Indicadores']);
        $lider = $indicadores->slots()->create(['name' => 'lider', 'quantity' => 1]);
        foreach (['anciao', 'servo'] as $role) {
            $lider->allowedRoles()->create(['role' => $role]);
        }
        $aux = $indicadores->slots()->create(['name' => 'auxiliar', 'quantity' => 2]);
        foreach (['servo', 'publicador'] as $role) {
            $aux->allowedRoles()->create(['role' => $role]);
        }

        $audio = MeetingRole::query()->create(['name' => 'Áudio e Vídeo']);
        $slot = $audio->slots()->create(['name' => 'equipe', 'quantity' => 2]);
        foreach (['anciao', 'servo', 'publicador'] as $role) {
            $slot->allowedRoles()->create(['role' => $role]);
        }
    }
}
