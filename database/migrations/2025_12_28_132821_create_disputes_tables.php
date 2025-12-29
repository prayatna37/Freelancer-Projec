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
        // 1. Disputes Table
        Schema::create('disputes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained()->onDelete('cascade');
            $table->foreignId('contract_id')->constrained()->onDelete('cascade');
            $table->foreignId('opened_by')->constrained('users');
            $table->foreignId('against_user_id')->constrained('users');
            $table->string('reason');
            $table->text('description');
            $table->enum('status', ['open', 'resolved', 'closed'])->default('open');
            $table->text('resolution_notes')->nullable();
            $table->decimal('refund_amount', 10, 2)->nullable();
            $table->decimal('release_amount', 10, 2)->nullable();
            $table->timestamps();
        });

        // 2. Dispute Attachments
        Schema::create('dispute_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dispute_id')->constrained()->onDelete('cascade');
            $table->string('path');
            $table->timestamps();
        });

        // 3. Dispute Events (Audit Log)
        Schema::create('dispute_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dispute_id')->constrained()->onDelete('cascade');
            $table->foreignId('actor_id')->constrained('users');
            $table->string('action'); // e.g., 'opened', 'admin_comment', 'resolved'
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dispute_events');
        Schema::dropIfExists('dispute_attachments');
        Schema::dropIfExists('disputes');
    }
};
