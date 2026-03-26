<?php

namespace Tests\Unit;

use App\DTOs\ScaleContext;
use App\Models\MeetingRole;
use App\Models\MeetingRoleSlot;
use App\Models\Person;
use App\Rules\PersonMeetingRoleBlockRule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PersonMeetingRoleBlockRuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_excludes_person_blocked_for_current_meeting_role(): void
    {
        $meetingRole = MeetingRole::query()->create(['name' => 'Indicadores']);
        $slot = MeetingRoleSlot::query()->create([
            'meeting_role_id' => $meetingRole->id,
            'name' => 'lider',
            'quantity' => 1,
        ]);

        $blocked = Person::query()->create([
            'name' => 'A',
            'role' => 'anciao',
            'active' => true,
        ]);
        $allowed = Person::query()->create([
            'name' => 'B',
            'role' => 'anciao',
            'active' => true,
        ]);

        $blocked->blockedMeetingRoles()->attach($meetingRole->id);

        $blocked->load('blockedMeetingRoles');
        $allowed->load('blockedMeetingRoles');

        $context = new ScaleContext(1, 2026, $meetingRole, $slot, collect());
        $rule = new PersonMeetingRoleBlockRule;

        $out = $rule->apply(collect([$blocked, $allowed]), $context);

        $this->assertCount(1, $out);
        $this->assertSame((int) $allowed->id, (int) $out->first()->id);
    }
}
