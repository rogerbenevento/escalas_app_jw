<?php

namespace Tests\Unit;

use App\DTOs\ScaleContext;
use App\Models\MeetingRole;
use App\Models\MeetingRoleSlot;
use App\Models\Person;
use App\Repositories\Contracts\PersonRestrictionRepository;
use App\Rules\RestrictionRule;
use Illuminate\Support\Collection;
use Mockery;
use Tests\TestCase;

class RestrictionRuleTest extends TestCase
{
    public function test_blocks_only_people_incompatible_with_current_role_assignments(): void
    {
        $meetingRole = new MeetingRole(['name' => 'Áudio e Vídeo']);
        $meetingRole->id = 1;

        $slot = new MeetingRoleSlot(['name' => 'equipe', 'quantity' => 2]);
        $slot->id = 1;
        $slot->meeting_role_id = 1;

        $candidateBlocked = new Person(['name' => 'Felipe', 'role' => 'servo', 'active' => true]);
        $candidateBlocked->id = 10;

        $candidateAllowed = new Person(['name' => 'Pedro', 'role' => 'servo', 'active' => true]);
        $candidateAllowed->id = 11;

        $repository = Mockery::mock(PersonRestrictionRepository::class);
        $repository
            ->shouldReceive('getPersonIdsIncompatibleWith')
            ->once()
            ->withArgs(function (iterable $assignedPersonIds): bool {
                return Collection::make($assignedPersonIds)->values()->all() === [7];
            })
            ->andReturn([10]);

        $rule = new RestrictionRule($repository);
        $context = new ScaleContext(12, 2026, $meetingRole, $slot, collect([7]));

        $out = $rule->apply(collect([$candidateBlocked, $candidateAllowed]), $context);

        $this->assertCount(1, $out);
        $this->assertSame(11, (int) $out->first()->id);
    }
}
