<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('week');
            $table->unsignedSmallInteger('year');
            $table->foreignId('meeting_role_id')->constrained('meeting_roles')->cascadeOnDelete();
            $table->foreignId('meeting_role_slot_id')->constrained('meeting_role_slots')->cascadeOnDelete();
            $table->foreignId('person_id')->constrained('people')->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['week', 'year']);
            $table->index(['meeting_role_id', 'week', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
