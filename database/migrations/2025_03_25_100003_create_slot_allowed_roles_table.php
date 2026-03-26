<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slot_allowed_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_role_slot_id')->constrained('meeting_role_slots')->cascadeOnDelete();
            $table->string('role');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slot_allowed_roles');
    }
};
