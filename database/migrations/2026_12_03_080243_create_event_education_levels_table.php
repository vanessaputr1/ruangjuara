<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_education_levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('education_level_id')->constrained('education_levels')->cascadeOnDelete();

            $table->unique(['event_id', 'education_level_id'], 'event_edu_level_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_education_levels');
    }
};