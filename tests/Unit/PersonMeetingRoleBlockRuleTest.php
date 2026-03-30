<?php

namespace Tests\Unit;

use App\DTOs\ScaleContext;
use App\Models\MeetingRole;
use App\Models\MeetingRoleSlot;
use App\Models\Person;
use App\Rules\EligibilityRule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PersonMeetingRoleBlockRuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_keeps_only_people_with_privilege_for_current_meeting_role(): void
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

        $blocked->meetingRolePrivileges()->attach($meetingRole->id);

        $blocked->load('meetingRolePrivileges');
        $allowed->load('meetingRolePrivileges');

        $context = new ScaleContext(1, 2026, $meetingRole, $slot, collect());
        $rule = new EligibilityRule;

        $out = $rule->apply(collect([$blocked, $allowed]), $context);

        $this->assertCount(1, $out);
        $this->assertSame((int) $blocked->id, (int) $out->first()->id);
    }
}
