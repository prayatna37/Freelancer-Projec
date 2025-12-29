<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('job_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->string('category');
            $table->text('description');
            $table->json('required_skills')->nullable();
            $table->enum('budget_type', ['fixed', 'hourly']);
            $table->decimal('budget_min', 10, 2)->nullable();
            $table->decimal('budget_max', 10, 2)->nullable();
            $table->string('timeline')->nullable();
            $table->enum('state', ['DRAFT', 'OPEN', 'IN_DISCUSSION', 'IN_PROGRESS', 'SUBMITTED', 'COMPLETED', 'CLOSED', 'DISPUTED'])->default('DRAFT');
            $table->timestamp('published_at')->nullable();
            $table->text('moderation_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_tasks');
    }
};
