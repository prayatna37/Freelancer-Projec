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
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('balance', 10, 2)->default(0.00); // 10 digits total, 2 decimal places
            $table->timestamps();
        });

        Schema::create('wallet_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_id')->constrained()->onDelete('cascade');
            $table->string('type'); // deposit, withdrawal, escrow_hold, escrow_release, freelancer_credit, platform_fee, refund
            $table->decimal('amount', 10, 2); // Signed amount. Negative for debits, positive for credits.
            $table->nullableMorphs('reference'); // reference_id, reference_type (e.g., Milestone)
            $table->json('meta')->nullable(); // Extra data like notes
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_ledgers');
        Schema::dropIfExists('wallets');
    }
};
