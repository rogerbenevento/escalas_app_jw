<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('person_meeting_role_block', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('people')->cascadeOnDelete();
            $table->foreignId('meeting_role_id')->constrained('meeting_roles')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['person_id', 'meeting_role_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('person_meeting_role_block');
    }
};
