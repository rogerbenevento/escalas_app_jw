<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('person_restrictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_a_id')->constrained('people')->cascadeOnDelete();
            $table->foreignId('person_b_id')->constrained('people')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['person_a_id', 'person_b_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('person_restrictions');
    }
};
