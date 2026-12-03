<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizers', function (Blueprint $table) {
            $table->id();
            $table->string('organization_name', 150);
            $table->string('official_email', 100)->unique();
            $table->string('password');
            $table->string('phone', 20);
            $table->string('logo')->nullable();
            $table->text('description')->nullable();
            $table->json('social_media')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizers');
    }
};