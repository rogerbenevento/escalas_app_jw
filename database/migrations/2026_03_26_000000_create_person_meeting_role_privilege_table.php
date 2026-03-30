<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('person_meeting_role_privilege', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('people')->cascadeOnDelete();
            $table->foreignId('meeting_role_id')->constrained('meeting_roles')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['person_id', 'meeting_role_id']);
        });

        $people = DB::table('people')->select('id')->get();
        $meetingRoleIds = DB::table('meeting_roles')->pluck('id');

        foreach ($people as $person) {
            $blockedIds = DB::table('person_meeting_role_block')
                ->where('person_id', $person->id)
                ->pluck('meeting_role_id');

            $allowedIds = $meetingRoleIds->diff($blockedIds)->values();
            $now = now();

            $rows = $allowedIds
                ->map(fn ($meetingRoleId) => [
                    'person_id' => $person->id,
                    'meeting_role_id' => $meetingRoleId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
                ->all();

            if ($rows !== []) {
                DB::table('person_meeting_role_privilege')->insert($rows);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('person_meeting_role_privilege');
    }
};
