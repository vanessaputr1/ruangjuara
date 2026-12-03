<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')->constrained('organizers')->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('event_type_id')->constrained('event_types')->restrictOnDelete();
            $table->string('title', 200);
            $table->string('slug', 230)->unique();
            $table->longText('description');
            $table->string('poster');
            $table->enum('fee_type', ['gratis', 'berbayar'])->default('gratis');
            $table->decimal('registration_fee', 12, 2)->nullable()->default(0);
            $table->string('total_prize')->nullable();
            $table->dateTime('deadline');
            $table->string('registration_link', 500);
            $table->string('guidebook_link', 500)->nullable();
            $table->longText('requirements');
            $table->string('contact', 150);
            $table->enum('publication_status', [
                'draft',
                'pending_verification',
                'revision',
                'rejected',
                'waiting_payment',
                'waiting_final_approval',
                'published',
            ])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->text('admin_note')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['publication_status', 'deadline']);
            $table->index('is_featured');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};