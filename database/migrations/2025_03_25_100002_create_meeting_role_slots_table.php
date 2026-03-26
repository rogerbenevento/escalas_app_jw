<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meeting_role_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_role_id')->constrained('meeting_roles')->cascadeOnDelete();
            $table->string('name');
            $table->unsignedTinyInteger('quantity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meeting_role_slots');
    }
};
